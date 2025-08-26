<!DOCTYPE html>
<html lang="en">
<head>
    <title>Customer Information</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('styles/Loans.css') }}">
</head>
<body>
    <div class="container">
        <h1><strong>Customer Information</strong></h1>
          <br></br>
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Surname</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Amount Disbursed</th>
                    <th>Disbursement Date</th>
                    <th>Repayment Date</th>
                    <th>Loan Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($customerLoans as $loan)
                    <tr>
                        <td>{{ $loan->name }}</td>
                        <td>{{ $loan->surname }}</td>
                        <td>{{ $loan->email }}</td>
                        <td>{{ $loan->contact_number }}</td>
                        <td>{{ number_format($loan->amount_disbursed, 2) }}</td>
                        <td>{{ $loan->disbursement_date->format('Y-m-d') }}</td>
                        <td>{{ $loan->repayment_date->format('Y-m-d') }}</td>
                        <td>
                            @if ($loan->loan_status == 'Due')
                                <span class="loan-status-due">{{ $loan->loan_status }}</span>
                            @else
                                <span class="loan-status-paid">{{ $loan->loan_status }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="back-icon">
        <a href="javascript:history.back()">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="4" d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 16.192 6.833q6.668 6.758 7.69 16.836Z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>
</body>
</html>