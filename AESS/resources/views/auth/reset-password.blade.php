
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reset Password - AESS</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            width: 360px;
            max-width: calc(100% - 70px);
            padding: 35px;
            border-radius: 10px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #383838;
        }

        p {
            text-align: center;
            color: #666;
            font-size: 14px;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 12px;
            background: #383838;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background: #222;
        }

        .message {
            padding: 10px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .error {
            background: #fff0ed;
            color: #a33;
        }

        .success {
            background: #e8f7e9;
            color: #287a35;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #383838;
        }
    </style>

</head>

<body>

    <div class="container">

        <h2>🔑 Reset Password</h2>

        <p>Enter your new password below.</p>

        @if ($errors->any())
            <div class="message error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">

            @csrf

            <input
                type="hidden"
                name="token"
                value="{{ $token }}"
            >

            <input
                type="password"
                name="password"
                placeholder="New Password"
                minlength="8"
                required
            >

            <input
                type="password"
                name="confirm_password"
                placeholder="Confirm New Password"
                minlength="8"
                required
            >

            <button type="submit">
                Reset Password
            </button>

        </form>

        <a href="{{ route('login') }}">
            ← Back to Sign In
        </a>

    </div>

</body>
</html>
