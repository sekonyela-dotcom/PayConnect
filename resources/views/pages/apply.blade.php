<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for the Loan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white font-sans flex justify-center items-start min-h-screen py-8">

    <div class="container bg-gray-100 rounded-lg shadow-lg p-6 w-full max-w-3xl">
        <h2 class="text-3xl text-center text-gray-800 mb-6 flex items-center justify-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                <path d="M18 15v3H6v-3H4v3c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-3zM7 9l1.41 1.41L11 7.83V16h2V7.83l2.59 2.58L17 9l-5-5z"/>
            </svg>
            Apply for the Loan
        </h2>

        {{-- Display session messages --}}
        @if (session('error'))
            <p class="text-red-600 font-medium mb-4">{{ session('error') }}</p>
        @endif

        @if (session('success'))
            <p class="text-green-700 bg-green-100 border border-green-200 p-3 rounded mb-4 font-semibold">{{ session('success') }}</p>
        @endif

        <form action="{{ route('loan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <input type="hidden" name="offer_id" value="{{ $offer->id }}">
            <input type="hidden" name="application_date" value="{{ now()->toDateString() }}">
            <input type="hidden" name="status" value="Pending">

            {{-- Loan Type --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Loan Type</label>
                <select name="loan_type" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="Personal" selected>Personal</option>
                    <option value="Education">Education</option>
                    <option value="Mortgage">Mortgage</option>
                    <option value="Auto">Auto</option>
                </select>
            </div>

            {{-- Payment Method --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Payment Method</label>
                <select name="payment_method" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="Mpesa" selected>Mpesa</option>
                    <option value="EcoCash">EcoCash</option>
                    <option value="Bank Transfer">Bank Transfer</option>
                </select>
            </div>

            {{-- Amount --}}
            <div>
                <label class="block text-gray-700 font-medium mb-1">Amount Disbursed</label>
                <input type="number" name="amount_disbursed" placeholder="Enter amount" class="w-full border-b border-gray-400 py-2 px-1 focus:outline-none focus:border-green-500">
            </div>

            {{-- Loan Term --}}
            <div class="max-w-xs">
                <label class="block text-gray-700 font-medium mb-1">Loan Term</label>
                <input type="text" name="loan_term" placeholder="e.g. 6 months" class="w-full border-b border-gray-400 py-2 px-1 focus:outline-none focus:border-green-500">
            </div>

            {{-- Contract Upload --}}
            <div class="flex items-center gap-3 mt-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18 15v3H6v-3H4v3c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2v-3zM7 9l1.41 1.41L11 7.83V16h2V7.83l2.59 2.58L17 9l-5-5z"/>
                </svg>
                <label class="text-green-600 font-medium cursor-pointer">Upload the Contract
                    <input type="file" name="contract_file" accept=".pdf,.doc,.docx" class="hidden" required>
                </label>
            </div>
            <p class="text-red-600 text-sm mt-1">You are advised to submit a valid document as it acts as collateral and integrity for application consideration.</p>

            {{-- Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4 mt-6 max-w-md">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-2 px-4 rounded w-full sm:w-1/2 transition">Submit</button>
                <button type="reset" class="bg-gray-400 hover:bg-gray-500 text-white py-2 px-4 rounded w-full sm:w-1/2 transition">Reset</button>
            </div>
        </form>
    </div>

    {{-- Back Icon --}}
    <div class="fixed bottom-5 left-5">
        <a href="javascript:history.back()" class="text-green-600 hover:text-green-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                <path stroke-linejoin="round" stroke-width="4" d="M44 40.836q-7.34-8.96-13.036-10.168t-10.846-.365V41L4 23.545L20.118 7v10.167q9.523.075 16.192 6.833q6.668 6.758 7.69 16.836Z"/>
            </svg>
        </a>
    </div>

</body>
</html>
