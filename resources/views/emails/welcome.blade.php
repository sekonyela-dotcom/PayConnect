<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome to PayConnect</title>
    <style>

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #333;
        }
        .container {
            background: white;
            max-width: 800px;
            width: 90%;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 40px 30px;
            text-align: center;
        }
        .logo {
            font-size: 30px;
            font-weight: bold;
            color: #28a745;
            margin: 0 20px;
        }
        h1 {
            font-size: 2.5rem;
            color: #22c55e; /* PayConnect green */
            margin-bottom: 10px;
        }
        p {
            font-size: 1.25rem;
            margin-top: 0;
            margin-bottom: 25px;
            line-height: 1.6;
        }
        .highlight {
            font-weight: 600;
            color: #16a34a;
        }
        .email-info {
            background: #d1fae5;
            border: 1px solid #a7f3d0;
            padding: 15px 20px;
            border-radius: 8px;
            font-size: 1rem;
            max-width: 400px;
            margin: 0 auto 35px;
            color: #065f46;
        }
        .btn-home {
            display: inline-block;
            background-color: #22c55e;
            color: white;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: background-color 0.3s ease;
        }
        .btn-home:hover {
            background-color: #16a34a;
        }
        .image-wrapper {
            margin-top: 40px;
        }
        .landing-img {
            max-width: 100%;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        @media (max-width: 600px) {
            h1 {
                font-size: 2rem;
            }
            p {
                font-size: 1rem;
            }
            .email-info {
                max-width: 100%;
            }
        }  
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">PayConnect</div>
        <h1>Welcome, {{ $user->name }} {{ $user->surname }}!</h1>
        <p>Thank you for registering with <span class="highlight">PayConnect</span>. We're excited to have you on board!</p>

        <div class="email-info">
            Your email <strong>{{ $user->email }}</strong> has been used to register with our application.
        </div>

        <a href="{{ env('APP_URL') }}/login" class="btn-home" aria-label="Go to homepage">Go to PayConnect Home</a>
    </div>
</body>
</html>
