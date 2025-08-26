<!DOCTYPE html>
<html lang="en">
<head>
    <title>Loan Applications</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('styles/applications.css') }}">
</head>
<body>
<div class="container">
    <h1><strong>Loan Applications</strong></h1>
    <br>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- LENDER VIEW --}}
    @if($viewType === 'lender')
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Applicant Fullname</th>
                    <th>Loan Type</th>
                    <th>Application Date</th>
                    <th>Payment Method</th>
                    <th>Contract File</th>
                    <th>Status</th>
                    <th>Loan Term</th>
                    <th>Amount Disbursed</th>
                    <th>Response</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($applications as $application)
                    <tr>
                        <td>{{ $application->id }}</td>
                        <td>{{ $application->applicant_fullname }}</td>
                        <td>{{ $application->loan_type }}</td>
                        <td>{{ $application->created_at->format('Y-m-d') }}</td>
                        <td>{{ $application->payment_method }}</td>
                        <td>
                            @if ($application->contract_file)
                                <a href="{{ asset($application->contract_file) }}" download>Download</a>
                            @else
                                No Contract
                            @endif
                        </td>
                        <td>
                            @if ($application->status == 'Pending')
                                <span class="status-pending">{{ $application->status }}</span>
                            @elseif ($application->status == 'Approved')
                                <span class="status-approved">{{ $application->status }}</span>
                            @else
                                <span class="status-rejected">{{ $application->status }}</span>
                            @endif
                        </td>
                        <td>{{ $application->loan_term }}</td>
                        <td>{{ $application->amount_disbursed ? number_format($application->amount_disbursed, 2) : 'N/A' }}</td>
                        <td>
                            @if ($application->status == 'Pending')
                                <form action="{{ route('loan_applications.approve', $application->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success">Approve</button>
                                </form>
                                <form action="{{ route('loan_applications.reject', $application->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Reject</button>
                                </form>
                            @else
                                <span>{{ $application->status }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- BORROWER VIEW --}}
    @if($viewType === 'borrower')
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Application ID</th>
                    <th>Offer Title</th>
                    <th>Company Name</th>
                    <th>Location</th>
                    <th>Application Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($applications as $application)
                    <tr>
                        <td>{{ $application->id }}</td>
                        <td>{{ $application->offer->title ?? 'N/A' }}</td>
                        <td>{{ $application->offer->company_name ?? 'N/A' }}</td>
                        <td>{{ $application->offer->location ?? 'N/A' }}</td>
                        <td>{{ $application->created_at->format('Y-m-d') }}</td>
                        <td>
                            @if ($application->status == 'Pending')
                                <span class="status-pending">{{ $application->status }}</span>
                            @elseif ($application->status == 'Approved')
                                <span class="status-approved">{{ $application->status }}</span>
                            @else
                                <span class="status-rejected">{{ $application->status }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
<div class="back-icon" style="margin-top: 30px;">
        <a href="javascript:history.back()" title="Go Back">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="4" d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 16.192 6.833q6.668 6.758 7.69 16.836Z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>
</body>
</html>