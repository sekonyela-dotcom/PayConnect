<?php

namespace App\Http\Controllers;

use App\Models\LoanApplication;
use App\Models\Offer;
use App\Models\CustomerLoanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LoanApplicationController extends Controller
{
    
    public function create($offerId)
    {
        // Retrieve the offer from the database
        $offer = Offer::findOrFail($offerId);

        // Pass the offer to the Blade view
        return view('pages.apply', compact('offer'));
    }

    public function store(Request $request)
    {
        // Validate incoming request
        $validated = $request->validate([
            'loan_type'        => 'required|string|max:255',
            'application_date' => 'required|date',
            'payment_method'   => 'required|string|max:255',
            'contract_file'    => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'status'           => 'required|string|max:50',
            'loan_term'        => 'required|string|max:50',
            'amount_disbursed' => 'nullable|numeric',
            'offer_id'         => 'required|integer|exists:offers,id', // passed in hidden field
        ]);

        // Handle file upload if provided
        $filePath = null;
        if ($request->hasFile('contract_file')) {
            $filePath = 'storage/' . $request->file('contract_file')->store('contracts', 'public');
        }

        // Create loan application
        LoanApplication::create([
            'applicant_fullname' => Auth::user()->name . " " . Auth::user()->surname, 
            'user_id'            => Auth::id(),
            'loan_type'          => $validated['loan_type'],
            'application_date'   => $validated['application_date'],
            'payment_method'     => $validated['payment_method'],
            'contract_file'      => $filePath,
            'status'             => $validated['status'],
            'loan_term'          => $validated['loan_term'],
            'offer_id'           => $validated['offer_id'],
            'amount_disbursed'   => $validated['amount_disbursed'] ?? null,
        ]);

        return redirect()->route('borrower.dashboard')->with('success', 'Loan application submitted successfully.');
    }

    // Display all loan applications for the logged-in user's offers
   // For LENDER
    public function index()
    {
        $userId = Auth::id();

        $applications = LoanApplication::whereHas('offer', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->orderByRaw("CASE WHEN status = 'Pending' THEN 0 ELSE 1 END") // Pending first
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.LoanApplications', [
            'applications' => $applications,
            'viewType' => 'lender' 
        ]);
    }

    // For BORROWER
    public function myApplications()
    {
        $userId = Auth::id();
    
        $applications = LoanApplication::with('offer') // eager load offers
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    
        return view('pages.LoanApplications', [
            'applications' => $applications,
            'viewType' => 'borrower'
        ]);
    }
    
        

    // Approve a loan application
    public function approve($id)
{
    $application = LoanApplication::with('user', 'offer')->findOrFail($id);

    // Verify the logged-in user owns the offer
    if ($application->offer->user_id !== Auth::id()) {
        return redirect()->route('loan_applications.index')->with('error', 'Unauthorized action.');
    }

    // Get interest rate and loan term (monthly simple interest)
    $interestRate = $application->offer->interest_rate / 100;
    $loanTermMonths = (int) filter_var($application->loan_term, FILTER_SANITIZE_NUMBER_INT);

    // Simple interest calculation
    $amountDisbursed = $application->amount_disbursed +
                       ($application->amount_disbursed * $interestRate * $loanTermMonths);

    $application->update([
        'status' => 'Approved',
        'amount_disbursed' => $amountDisbursed,
    ]);

    // Calculate dates
    $approvalDate = now();
    $disbursementDate = $approvalDate->copy()->addDays(3);
    $repaymentDate = $disbursementDate->copy()->addMonths($loanTermMonths);

    // Get borrower info from users table
    $borrower = $application->user; // assumes LoanApplication has `user()` relation

    CustomerLoanDetail::create([
        'user_id' => Auth::id(),
        'loan_application_id' => $application->id,
        'name' => $borrower->name, 
        'surname' => $borrower->surname,
        'email' => $borrower->email, // ✅ real email from users table
        'contact_number' => $borrower->contact_number ?? '+266 5000 1234', // fallback placeholder
        'amount_disbursed' => $amountDisbursed,
        'disbursement_date' => $disbursementDate,
        'repayment_date' => $repaymentDate,
        'loan_status' => 'Due',
    ]);

    return redirect()->route('loan_applications.index')->with('success', 'Application approved successfully.');
}    

   // Reject a loan application
    public function reject($id)
    {
        $application = LoanApplication::findOrFail($id);

        // Verify the logged-in user owns the offer
        if ($application->offer->user_id !== Auth::id()) {
            return redirect()->route('loan_applications.index')->with('error', 'Unauthorized action.');
        }

        $application->update(['status' => 'Rejected']);

        return redirect()->route('loan_applications.index')->with('success', 'Application rejected successfully.');
    }

   
}