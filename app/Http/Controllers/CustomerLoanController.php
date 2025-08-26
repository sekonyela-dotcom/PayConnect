<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\CustomerLoanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class CustomerLoanController extends Controller
{
    public function index()
{
    $userId = Auth::id();
    $customerLoans = CustomerLoanDetail::where('user_id', $userId)->get();

    return view('pages.customer_loan', compact('customerLoans'));
}



public function CustomerLoans()
{
    $user = Auth::user();

    // Get approved loan applications for the user with related offer and loan details
    $loanApplications = LoanApplication::with([
        'offer',
        'customerLoanDetails' => function ($query) {
            $query->orderBy('repayment_date', 'asc');
        }
    ])
    ->where('user_id', $user->id)
    ->where('status', 'Approved')
    ->get();

    // Get first loan detail per loan application
    $loanData = $loanApplications->map(function ($loan) {
        $firstDetail = $loan->customerLoanDetails->first();

        return [
            'loan_id' => $loan->id,
            'user_id' => $loan->user_id,
            'status' => $loan->status,
            'amount_disbursed' => $loan->amount_disbursed,
            'offer_id' => $loan->offer->id ?? null,
            'company_name' => $loan->offer->company_name ?? null,
            'company_logo' => $loan->offer->company_logo ?? null,
            'loan_detail_id' => $firstDetail->id ?? null,
            'repayment_date' => $firstDetail->repayment_date ?? null,
            'loan_status' => $firstDetail->loan_status ?? null,
            'payment_method' => $loan->payment_method ?? null,
            'remaining_amount' => $firstDetail ? bcsub((string) $firstDetail->amount_disbursed, 
            (string) ($firstDetail->amount_paid ?? 0), 2) : null,
            'amount_paid' => $firstDetail ? ($firstDetail->amount_paid ?? 0) : null,
        ];
    });

    // Statistics
    $totalLoans = $loanData->count();
    $paidLoans = $loanData->where('loan_status', 'Paid')->count();
    $dueLoans = $loanData->where('loan_status', 'Due')->count();
    $paidVsDue = ['Paid Loans' => $paidLoans, 'Due Loans' => $dueLoans];

    // First due loan for repayment section
    $dueLoanApplication = $loanData->firstWhere('loan_status', 'Due');

    // Loans by Month
    $loansByMonth = $loanData
        ->filter(fn($loan) => $loan['repayment_date']) 
        ->groupBy(function ($loan) {
            return Carbon::parse($loan['repayment_date'])->format('M Y'); 
        })
        ->map(fn($group) => ['month' => $group->first()['repayment_date'] ? Carbon::parse($group->first()['repayment_date'])->format('M Y') : '', 'count' => $group->count()])
        ->values();

    return view('pages.loans', compact(
        'loanData',
        'totalLoans',
        'paidLoans',
        'dueLoans',
        'paidVsDue',
        'dueLoanApplication',
        'loansByMonth'
    ));
}
public function Repayment(Request $request)
    {
        \Log::info('Repayment request received', [
            'loan_id' => $request->input('loan_id'),
            'amount' => $request->input('amount'),
            'user_id' => Auth::id(),
        ]);

        try {
            // Validate request inputs
            $request->validate([
                'loan_id' => 'required|integer|exists:customer_loan_details,id',
                'amount' => 'required|numeric|min:0.01',
                'account_number' => 'required|string|max:255',
                'pin' => 'required|string|max:255',
            ]);

            $userId = Auth::id();
            $loanDetailId = $request->input('loan_id');
            $paidAmount = $request->input('amount');
            $paidAmountFloat = number_format((float) $paidAmount, 2, '.', '');

            // Step 1: Fetch the customer loan detail
            $loanDetail = CustomerLoanDetail::where('id', $loanDetailId)->firstOrFail();

            // Step 2: Fetch the related loan application and ensure it belongs to the logged-in user
            $loanApplication = LoanApplication::where('id', $loanDetail->loan_application_id)
                ->where('user_id', $userId)
                ->firstOrFail();

            // Step 3: Check for valid disbursed amount and payment status
            if ($loanDetail->amount_disbursed <= 0) {
                return redirect()->back()->with('error', 'This loan has no disbursed amount to repay.');
            }
            if ($loanDetail->payment_status === 'Fully Paid') {
                return redirect()->back()->with('error', 'This loan is already fully paid.');
            }

            // Step 4: Prevent overpayment
            $remainingAmountFloat = bcsub((string) $loanDetail->amount_disbursed, (string) $loanDetail->amount_paid, 2);

            \Log::info('Repayment values', [
                'loan_id' => $loanDetailId,
                'paid_amount' => $paidAmountFloat,
                'amount_disbursed' => $loanDetail->amount_disbursed,
                'amount_paid' => $loanDetail->amount_paid,
                'remaining_amount' => $remainingAmountFloat,
            ]);

            if (bccomp($paidAmountFloat, $remainingAmountFloat, 2) > 0) {
                return redirect()->back()->with('error', 'Payment exceeds remaining loan amount.');
            }

            // Step 5: Update the amount_paid in customer_loan_details
            $loanDetail->amount_paid = bcadd((string) $loanDetail->amount_paid, $paidAmountFloat, 2);

            // Step 6: Update payment_status and loan_status
            if (bccomp($loanDetail->amount_paid, $loanDetail->amount_disbursed, 2) >= 0) {
                $loanDetail->payment_status = 'Fully Paid';
                $loanDetail->loan_status = 'Paid';
            } else {
                $loanDetail->payment_status = 'In Progress';
                $loanDetail->loan_status = 'Due';
            }

            $loanDetail->save();

            // Step 7: Update loan_application status if fully paid
            if ($loanDetail->payment_status === 'Fully Paid') {
                $loanApplication->status = 'Paid';
                $loanApplication->save();
            }

            return redirect()->back()->with([
                'success' => 'Repayment processed successfully!',
                'remaining_amount' => bcsub((string) $loanDetail->amount_disbursed, (string) $loanDetail->amount_paid, 2),
                'payment_status' => $loanDetail->payment_status,
                'loan_status' => $loanDetail->loan_status,
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', ['errors' => $e->errors()]);
            return redirect()->back()->withErrors($e->validator)->withInput();
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            \Log::error('Loan or application not found', ['loan_id' => $request->input('loan_id'), 'user_id' => Auth::id()]);
            return redirect()->back()->with('error', 'Loan not found or you do not have permission to repay this loan.');
        } catch (\Exception $e) {
            \Log::error('Repayment failed', ['error' => $e->getMessage(), 'loan_id' => $request->input('loan_id')]);
            return redirect()->back()->with('error', 'Payment failed: ' . $e->getMessage());
        }
    }
}