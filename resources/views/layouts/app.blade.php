<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PayConnect</title>
    <link rel="stylesheet" href="{{ asset('styles/LandingPage.css') }}">
    @livewireStyles
    @livewireScripts
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">PayConnect</div>
            <div class="auth-buttons">
                <a href="{{ route('login.form') }}" class="login">Sign In</a>
                <a href="{{ route('register.form') }}" class="register">Sign Up</a>
            </div>
        </header>
        <main>
            <div class="hero">
                <div class="hero-text">
                    {{-- Display session success message --}}
                    @if (session('success'))
                        <p style="color: green; font-weight: 600;">{{ session('success') }}</p>
                    @endif
                    <h1>Digital Lending</h1><br>
                    <h1 class="indent">Made Simple.</h1>
                    <p>Connecting Lenders and borrowers seamlessly.</p>
                    <button class="get-started"><strong>Get Connected</strong></button>
                </div>
                <div class="illustration">
                    <img src="{{ asset('assets/phone-with-card.jpg') }}" alt="Phone with Credit Card" width="300" height="400" />
                </div>
            </div>
            <div class="features">
                <div class="feature-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 16 16" fill="#18a745">
                        <path fill="#18a745" fill-rule="evenodd" d="M14 2H2v7a6 6 0 0 0 12 0zM5.854 7.146l-.708.708L7.5 10.207l3.854-3.853l-.707-.708L7.5 8.793z" clip-rule="evenodd"/>
                    </svg>
                    <h3>Secure Transactions</h3>
                    <p>All the users details are verified for integrity</p>
                </div>
                <div class="feature-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="#18a745">
                        <g fill="none" stroke="#18a745" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                            <path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12s4.477 10 10 10"/>
                            <path d="M13 2.05S16 6 16 12m-5 9.95S8 18 8 12s3-9.95 3-9.95M2.63 15.5H12m-9.37-7h18.74m-2.37 9V19h1.5"/>
                            <path d="M19 23a4 4 0 1 0 0-8a4 4 0 0 0 0 8"/>
                        </g>
                    </svg>
                    <h3>Real Time Updates</h3>
                    <p>The updates are shared with the user via email</p>
                </div>
                <div class="feature-card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="#18a745">
                        <path fill="#18a745" d="M20 16a3 3 0 0 0-1.73.56l-2.45-1.45A3.7 3.7 0 0 0 16 14a4 4 0 0 0-3-3.86V7.82a3 3 0 1 0-2 0v2.32A4 4 0 0 0 8 14a3.7 3.7 0 0 0 .18 1.11l-2.45 1.45A3 3 0 0 0 4 16a3 3 0 1 0 3 3a3 3 0 0 0-.12-.8l2.3-1.37a4 4 0 0 0 5.64 0l2.3 1.37A3 3 0 1 0 20 16M4 20a1 1 0 1 1 1-1a1 1 0 0 1-1 1m8-16a1 1 0 1 1-1 1a1 1 0 0 1 1-1m0 12a2 2 0 1 1 2-2a2 2 0 0 1-2 2m8 4a1 1 0 1 1 1-1a1 1 0 0 1-1 1"/>
                    </svg>
                    <h3>Payment Gateways</h3>
                    <p>PayConnect provides you with smart and modern payment gateways in the Fintech Industry</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>