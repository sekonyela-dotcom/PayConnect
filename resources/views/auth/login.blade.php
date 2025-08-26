<!DOCTYPE html>
<html lang="en">
<head>
<script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <meta charset="UTF-8" />
    <title>Login</title>
    <style>
        body {
            min-height: 100vh;
            background-color: #fff;
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .container {
            min-height: 100vh;
            background-color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
        }
        .form-container {
            width: 100%;
            max-width: 500px;
            background-color: #f3f4f6;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 32px;
        }
        h1 {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 24px;
            color: #000;
        }
        label {
            display: block;
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #333;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 20px;
            outline: none;
            font-size: 16px;
            box-sizing: border-box;
        }
        .button {
            background-color: #22c55e;
            color: #fff;
            padding: 10px 24px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .link-text {
            font-size: 20px;
            color: #555;
            margin-left: 10px;
        }
        .link {
            color: #22c55e;
            text-decoration: none;
            font-weight: 500;
        }
        .form-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .icon-link {
            position: fixed;
            bottom: 50px;
            left: 100px;
            color: #22c55e;
            text-decoration: none;
            font-size: 50px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-container">
        <h1>Login</h1>

        {{-- Show validation errors --}}
        @if ($errors->any())
            <div style="color: red; margin-bottom: 10px;">
                <ul style="margin:0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div>
                <label for="email">Enter email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    placeholder="sekonyela@gmail.com"
                    value="{{ old('email') }}"
                    required
                />
            </div>

            <div>
                <label for="password">Enter Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="***********"
                    required
                />
            </div>

            <div class="form-footer">
                <button type="submit" class="button">Login</button>
                <span class="link-text">
                    No account? <a href="{{ route('register.form') }}" class="link">Click Here</a>
                </span>
            </div>
        </form>
    </div>

    {{-- Home Icon (simple Unicode house emoji used here) --}}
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
