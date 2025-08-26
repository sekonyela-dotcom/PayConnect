<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Management</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>
    <style>
        .chart-container { position: relative; height: 250px; width: 100%; padding: 20px; }
        .highlight { border: 2px solid #3B82F6; }
        .back-icon a {
            color: #28a745;
            text-decoration: none;
        }
        .back-icon svg {
            width: 50px;
            height: 50px;
            margin: 50px;
        }
        .error { color: #e3342f; font-size: 0.875rem; }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <br>
    <div class="container mx-auto p-6">
        <!-- Loan Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-blue-500 text-white p-4 rounded-lg text-center">
                <h3 class="text-lg font-semibold">Total Loans</h3>
                <p class="text-2xl">{{ $totalLoans }}</p>
            </div>
            <div class="bg-green-500 text-white p-4 rounded-lg text-center">
                <h3 class="text-lg font-semibold">Paid Loans</h3>
                <p class="text-2xl">{{ $paidLoans }}</p>
            </div>
            <div class="bg-yellow-500 text-white p-4 rounded-lg text-center">
                <h3 class="text-lg font-semibold">Due Loans</h3>
                <p class="text-2xl">{{ $dueLoans }}</p>
            </div>
        </div>

        <!-- Statistics Charts -->
        <div class="bg-white p-6 rounded-lg shadow mb-6">
            <h2 class="text-xl font-bold mb-4">Statistics</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="chart-container">
                    <h3 class="text-md font-semibold mb-2">Paid vs Due</h3>
                    <canvas id="paidVsDueChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3 class="text-md font-semibold mb-2">Loan Repayment Months</h3>
                    <canvas id="loansByMonthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Repayment Section -->
        <div class="bg-white p-6 rounded-lg shadow mb-6 w-full mx-auto">
            <h2 class="text-xl font-bold mb-4">Repayment</h2>
            <!-- Session Messages -->
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
                    {{ session('success') }}
                    @if(session('remaining_amount'))
                        <p>Remaining Amount: ${{ number_format(session('remaining_amount'), 2) }}</p>
                    @endif
                    @if(session('payment_status'))
                        <p>Payment Status: {{ session('payment_status') }}</p>
                    @endif
                    @if(session('loan_status'))
                        <p>Loan Status: {{ session('loan_status') }}</p>
                    @endif
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            @forelse($loanData->where('loan_status', 'Due') as $loan)
                @if($loan['loan_detail_id'] && $loan['amount_disbursed'] > 0)
                    <div class="loan-card mb-4 p-4 bg-gray-50 rounded-lg shadow flex items-center" id="loan-card-{{ $loan['loan_detail_id'] }}">
                        <!-- Company Logo -->
                        @if($loan['company_logo'])
                            <img src="{{ asset('storage/' . $loan['company_logo']) }}" 
                                 alt="Company Logo" class="w-10 h-10 mr-4 rounded-full object-cover">
                        @else
                            <span class="iconify text-gray-400 w-10 h-10 mr-4" data-icon="mdi:domain"></span>
                        @endif

                        <!-- Loan Details -->
                        <div class="flex-1">
                            <h3 class="text-md font-semibold">{{ $loan['company_name'] ?? 'N/A' }}</h3>
                            <p>Disbursed Amount: ${{ number_format($loan['amount_disbursed'] ?? 0, 2) }}</p>
                            @if($loan['amount_paid'] > 0)
                                <p>Amount Paid: ${{ number_format($loan['amount_paid'] ?? 0, 2) }}</p>
                                <p>Remaining Amount: ${{ number_format($loan['remaining_amount'] ?? 0, 2) }}</p>
                            @endif
                            <p class="text-sm text-gray-600">Payment Method: {{ $loan['payment_method'] ?? 'N/A' }}</p>
                            <p class="text-sm text-gray-500">Repayment Date: {{ $loan['repayment_date'] ?? 'N/A' }}</p>
                        </div>

                        <!-- Status Badge -->
                        <span class="bg-yellow-200 text-yellow-800 text-xs font-semibold px-2 py-1 rounded mr-4">
                            Due
                        </span>

                        <!-- Payment Button -->
                        @php $methodId = strtolower($loan['payment_method'] ?? ''); @endphp
                        @if(in_array($methodId, ['mpesa', 'ecocash', 'bank transfer']))
                            <button 
                                class="payment-method mt-3 p-2 rounded focus:outline-none border"
                                data-loan-id="{{ $loan['loan_detail_id'] }}" 
                                data-method="{{ $methodId }}"
                            >
                                @if($methodId === 'mpesa')
                                    <img src="{{ asset('storage/payments/mpesa.png') }}" alt="Mpesa" class="w-16 h-10">
                                @elseif($methodId === 'ecocash')
                                    <img src="{{ asset('storage/payments/ecocash.png') }}" alt="Ecocash" class="w-16 h-10">
                                @elseif($methodId === 'bank transfer')
                                    <img src="{{ asset('storage/payments/bank.png') }}" alt="Bank Transfer" class="w-16 h-10">
                                @endif
                            </button>
                        @endif

                        <!-- Hidden Repayment Form -->
                        <div class="repayment-form hidden mt-4 p-4 bg-gray-100 md:w-3/4 lg:w-1/2 rounded">
                            <form class="space-y-4" action="{{ route('customer-loan.repay') }}" method="POST">
                                @csrf
                                <input type="hidden" name="loan_id" value="{{ $loan['loan_detail_id'] }}">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Amount</label>
                                    <input type="number" name="amount" min="1" step="0.01" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                    @error('amount')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Account Number</label>
                                    <input type="text" name="account_number" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                    @error('account_number')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">PIN</label>
                                    <input type="password" name="pin" class="mt-1 block w-full border-gray-300 rounded-md" required>
                                    @error('pin')
                                        <span class="error">{{ $message }}</span>
                                    @enderror
                                </div>
                                <button class="payButton bg-blue-500 text-white px-4 py-2 rounded mt-2 focus:outline-none" type="submit">PAY</button>
                            </form>
                            <p class="processingStatus mt-2 text-blue-500 hidden">Processing...</p>
                        </div>
                    </div>
                @endif
            @empty
                <p class="text-gray-500">No due loans at the moment.</p>
            @endforelse
        </div>
    </div>

    <script>
        const paidVsDue = @json($paidVsDue);
        const loansByMonth = @json($loansByMonth);

        // Charts
        new Chart(document.getElementById('paidVsDueChart'), {
            type: 'pie',
            data: {
                labels: Object.keys(paidVsDue),
                datasets: [{
                    data: Object.values(paidVsDue),
                    backgroundColor: ['#48BB78', '#F6AD55']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });

        new Chart(document.getElementById('loansByMonthChart'), {
            type: 'bar',
            data: {
                labels: loansByMonth.map(i => i.month),
                datasets: [{
                    label: 'Loans',
                    data: loansByMonth.map(i => i.count),
                    backgroundColor: '#63B3ED'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        document.querySelectorAll('.payment-method').forEach(btn => {
            btn.addEventListener('click', function () {
                const loanId = this.dataset.loanId;

                // Hide all forms and remove highlights
                document.querySelectorAll('.repayment-form').forEach(f => f.classList.add('hidden'));
                document.querySelectorAll('.loan-card').forEach(c => c.classList.remove('highlight'));

                // Show form for this card
                const card = document.getElementById('loan-card-' + loanId);
                if (card) {
                    const formContainer = card.querySelector('.repayment-form');
                    formContainer.classList.remove('hidden');
                    card.classList.add('highlight');

                    // Set loan_id for this form
                    formContainer.querySelector('input[name="loan_id"]').value = loanId;
                }

                // Show processing text when submitting
                const form = card.querySelector('form');
                const processingStatus = card.querySelector('.processingStatus');

                if (form && processingStatus) {
                    form.addEventListener('submit', () => {
                        processingStatus.classList.remove('hidden');
                    });
                }
            });
        });
    </script>

    <div class="back-icon">
        <a href="javascript:history.back()">
            <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48">
                <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="4" d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 16.192 6.833q6.668 6.758 7.69 16.836Z" clip-rule="evenodd"/>
            </svg>
        </a>
    </div>
</body>
</html>