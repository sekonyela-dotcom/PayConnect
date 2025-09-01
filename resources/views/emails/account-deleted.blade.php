<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Deleted</title>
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
            max-width: 700px;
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
            margin-bottom: 20px;
        }
        h1 {
            font-size: 2rem;
            color: #22c55e;
            margin-bottom: 10px;
        }
        p {
            font-size: 1.2rem;
            margin-top: 0;
            margin-bottom: 25px;
            line-height: 1.5;
        }
        @media (max-width: 600px) {
            h1 { font-size: 1.5rem; }
            p { font-size: 1rem; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">PayConnect</div>
        <h1>Hello, {{ $user->name }} {{ $user->surname }}</h1>
        <p>
            This is a notification that your PayConnect account associated with
            <strong>{{ $user->email }}</strong> has been permanently deleted.
        </p>
        <p>If you did not request this deletion, please contact our support immediately.</p>
    </div>
</body>
</html>
