<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | AESS</title>
    <link rel="stylesheet" href="{{ asset('assets/login.css') }}">
    <style>
        .reset-panel{width:min(460px,calc(100% - 36px));margin:8vh auto;background:#fffdf0;border-radius:18px;padding:38px;box-shadow:0 12px 40px rgba(36,36,36,.10)}
        .reset-brand{text-align:center;color:#6f1d2b;font-weight:800;letter-spacing:1px;line-height:1.5;margin-bottom:28px}
        .reset-panel h1{text-align:center;font-size:27px;margin:0 0 10px;color:#242424}
        .reset-panel .intro{text-align:center;color:#777;line-height:1.6;margin-bottom:25px}
        .reset-field{margin:16px 0}
        .reset-field label{display:block;font-size:14px;font-weight:600;margin-bottom:8px}
        .reset-field input{width:100%;box-sizing:border-box;padding:14px 15px;border:1px solid #d9d4cf;border-radius:9px;font-size:15px;background:white}
        .reset-submit{width:100%;padding:14px;border:0;border-radius:9px;background:#6f1d2b;color:white;font-size:15px;font-weight:700;cursor:pointer;margin-top:12px}
        .reset-message{padding:12px;border-radius:8px;margin:14px 0;font-size:13px;line-height:1.5}
        .reset-error{background:#fff0ed;color:#a33}
        .reset-back{display:block;text-align:center;color:#6f1d2b;margin-top:22px;text-decoration:none}
        @media(max-width:520px){.reset-panel{padding:26px 20px}}
    </style>
</head>
<body class="login-body">
    <main class="reset-panel">
        <div class="reset-brand">AUTISM EARLY SCREENING<br>SUPPORT SYSTEM</div>
        <h1>🔑 Reset Password</h1>
        <p class="intro">Enter your new password below to regain access to your account.</p>

        @if ($errors->any())
            <div class="reset-message reset-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="reset-field">
                <label for="password">New Password</label>
                <input id="password" type="password" name="password" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="reset-field">
                <label for="confirm_password">Confirm New Password</label>
                <input id="confirm_password" type="password" name="confirm_password" minlength="8" autocomplete="new-password" required>
            </div>
            <button class="reset-submit" type="submit">Reset Password</button>
        </form>
        <a class="reset-back" href="{{ route('login') }}">← Back to Sign In</a>
    </main>
</body>
</html>
