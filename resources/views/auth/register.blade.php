<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <meta charset="UTF-8" />
    <title>Register</title>
    <style>
        body {
            background-color: #F5F5F5;
            font-size: 20px;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            background-color: #F5F5F5;
        }
        h2 {
            text-align: center;
            font-size: 30px;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            width: 100%;
            padding: 8px 0;
            border: none;
            border-bottom: 1px solid #ccc;
            outline: none;
            font-size: 16px;
            background: transparent;
            box-sizing: border-box;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .submit-button,
        .reset-button {
            background-color: #28a745;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .link {
            margin-top: 15px;
            font-weight: 500;
            font-size: 16px;
            color: #22c55e;
            text-decoration: none;
            text-align: center;
        }
        .error-message {
            color: red;
            margin-bottom: 10px;
        }
        .home-icon-link {
            position: fixed;
            bottom: 20px;
            left: 100px;
            color: #22c55e;
            text-decoration: none;
            font-size: 50px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Register</h2>

    {{-- Display validation errors --}}
    @if ($errors->any())
        <div class="error-message">
            <ul style="margin:0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Display session error message --}}
    @if (session('error'))
        <p class="error-message">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <label for="firstName">First Name</label>
            <input id="firstName" name="first_name" type="text" value="{{ old('first_name') }}" required />
        </div>

        <div class="form-group">
            <label for="lastName">Last Name</label>
            <input id="lastName" name="last_name" type="text" value="{{ old('last_name') }}" required />
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required />
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required />
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required />
        </div>

        <div class="form-group">
            <label for="userType">User Type</label>
            <select id="userType" name="user_type" required>
                <option value="Lender" {{ old('user_type') == 'Lender' ? 'selected' : '' }}>Lender</option>
                <option value="Borrower" {{ old('user_type') == 'Borrower' ? 'selected' : '' }}>Borrower</option>
            </select>
        </div>

        <div class="button-group">
            <button type="submit" class="submit-button">Submit</button>
            <button type="reset" class="reset-button">Reset</button>
        </div>
    </form>

    <p class="link">
        Already have an account? <a href="{{ route('login.form') }}" style="color:#22c55e;">Click here</a>
    </p>

    <a href="{{ url('/') }}" title="Home" style="
    position: fixed;
    bottom: 20px;
    left: 100px;
    color: #22c55e;
    text-decoration: none;
    cursor: pointer;
">
  <span class="iconify" data-icon="mdi:home" data-width="50" data-height="50"></span>
</a>
</div>

</body>
</html>
