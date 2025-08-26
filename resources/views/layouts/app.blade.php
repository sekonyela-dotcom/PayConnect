
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
    @livewireScripts
</head>
<body class="bg-gray-50 min-h-screen flex flex-col items-center font-sans">

    <!-- Header -->
    <header class="w-full flex justify-between items-center px-6 py-4 bg-white border-b border-gray-200">
        <div class="text-2xl md:text-3xl font-bold text-green-600">PayConnect</div>
        <div class="flex space-x-3">
            <a href="{{ route('login.form') }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-md text-sm md:text-base hover:bg-green-700">Sign In</a>
            <a href="{{ route('register.form') }}" 
               class="bg-green-600 text-white px-4 py-2 rounded-md text-sm md:text-base hover:bg-green-700">Sign Up</a>
        </div>
    </header>

    <!-- Main -->
    <main class="w-11/12 md:w-4/5 text-center py-12 md:py-20">
        
        <!-- Hero Section -->
        <div class="flex flex-col lg:flex-row justify-between items-center mb-16">
            <!-- Text -->
            <div class="text-left max-w-xl lg:ml-16">
                {{-- Display session success message --}}
                @if (session('success'))
                <p class="text-green-600 font-semibold mb-2">
                    {{ session('success') }}
                </p>
                @endif

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-800 leading-tight">
                    Digital Lending
                </h1>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-800 leading-tight ml-8 lg:ml-24">
                    Made Simple.
                </h1>

                <p class="text-lg md:text-xl text-gray-600 mt-4">
                    Connecting Lenders and borrowers seamlessly.
                </p>

                <button class="mt-6 bg-green-600 text-white px-6 py-3 text-lg rounded-md hover:bg-green-700">
                    <strong>Get Connected</strong>
                </button>
            </div>

            <!-- Illustration -->
            <div class="mt-10 lg:mt-0 lg:mr-16">
                <img src="{{ asset('assets/phone-with-card.jpg') }}" 
                     alt="Phone with Credit Card" 
                     class="w-64 md:w-72 lg:w-80 rounded-md shadow-md" />
            </div>
        </div>

        <!-- Features -->
        <div class="grid gap-8 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 mt-10">
            
            <!-- Feature 1 -->
            <div class="bg-gray-100 p-6 rounded-2xl shadow text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-4" width="50" height="50" viewBox="0 0 16 16" fill="#18a745">
                    <path fill="#18a745" fill-rule="evenodd"
                        d="M14 2H2v7a6 6 0 0 0 12 0zM5.854 7.146l-.708.708L7.5 10.207l3.854-3.853l-.707-.708L7.5 8.793z"
                        clip-rule="evenodd"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-800">Secure Transactions</h3>
                <p class="text-gray-600 text-sm mt-2">All the users details are verified for integrity</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-gray-100 p-6 rounded-2xl shadow text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-4" width="50" height="50" viewBox="0 0 24 24" fill="#18a745">
                    <g fill="none" stroke="#18a745" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                        <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12s4.477 10 10 10"/>
                        <path d="M13 2.05S16 6 16 12m-5 9.95S8 18 8 12s3-9.95 3-9.95M2.63 15.5H12m-9.37-7h18.74m-2.37 9V19h1.5"/>
                        <path d="M19 23a4 4 0 1 0 0-8a4 4 0 0 0 0 8"/>
                    </g>
                </svg>
                <h3 class="text-lg font-semibold text-gray-800">Real Time Updates</h3>
                <p class="text-gray-600 text-sm mt-2">The updates are shared with the user via email</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-gray-100 p-6 rounded-2xl shadow text-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto mb-4" width="50" height="50" viewBox="0 0 24 24" fill="#18a745">
                    <path fill="#18a745" 
                        d="M20 16a3 3 0 0 0-1.73.56l-2.45-1.45A3.7 3.7 0 0 0 16 14a4 4 0 0 0-3-3.86V7.82a3 3 0 1 0-2 0v2.32A4 4 0 0 0 8 14a3.7 3.7 0 0 0 .18 1.11l-2.45 1.45A3 3 0 0 0 4 16a3 3 0 1 0 3 3a3 3 0 0 0-.12-.8l2.3-1.37a4 4 0 0 0 5.64 0l2.3 1.37A3 3 0 1 0 20 16M4 20a1 1 0 1 1 1-1a1 1 0 0 1-1 1m8-16a1 1 0 1 1-1 1a1 1 0 0 1 1-1m0 12a2 2 0 1 1 2-2a2 2 0 0 1-2 2m8 4a1 1 0 1 1 1-1a1 1 0 0 1-1 1"/>
                </svg>
                <h3 class="text-lg font-semibold text-gray-800">Payment Gateways</h3>
                <p class="text-gray-600 text-sm mt-2">PayConnect provides you with smart and modern payment gateways in the Fintech Industry</p>
            </div>
        </div>
    </main>
</body>
</html>
