
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign In | AESS</title>

    <link rel="stylesheet" href="{{ asset('assets/login.css') }}">
</head>

<body class="login-body">

    <div class="login-container">

        <header class="login-header">
            <div class="login-brand">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </div>

            <a href="{{ url('/') }}" class="login-back">
                ← Back
            </a>
        </header>

        <main class="login-main">

            <section class="login-visual">

                <div class="shape shape-pink"></div>
                <div class="shape shape-green"></div>

                <div class="login-visual-content">

                    <h2>
                        AUTISM EARLY SCREENING<br>
                        SUPPORT SYSTEM
                    </h2>

                    <img
                        src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSXes1COcO7JF7yk8_mCONl3_OJLOI-vACFFVlOzWJjYQ&s=10"
                        alt="Autism Awareness Day"
                        class="autism-logo"
                    >

                </div>

            </section>

            <section class="login-form-section">

                <div class="login-form-wrapper">

                    <h1>Sign In</h1>

                    @if (session('success'))
                        <div class="login-success" role="status" style="background:#edf8ee;color:#286b36;padding:12px 14px;border-radius:8px;margin:14px 0;font-size:13px;line-height:1.5;">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="login-error">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.submit') }}">
                        @csrf

                        <div class="login-input-group">

                            <span class="input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                    <path d="M3 7l9 7 9-7"></path>
                                </svg>
                            </span>

                            <input
                                type="email"
                                name="email"
                                placeholder="Email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                            >

                        </div>

                        <div class="login-input-group">

                            <span class="input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <rect x="4" y="10" width="16" height="11" rx="2"></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                    <circle cx="12" cy="15" r="1"></circle>
                                    <path d="M12 16v2"></path>
                                </svg>
                            </span>

                            <div class="password-wrapper">

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="toggle-password"
                                    onclick="togglePassword()"
                                    aria-label="Show or hide password"
                                >
                                    <svg id="eye-icon" viewBox="0 0 24 24">
                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </button>

                            </div>

                        </div>

                        <div class="login-forgot">
                            <a href="{{ url('/forgot-password') }}">
                                Forgot password?
                            </a>
                        </div>

                        <button type="submit" class="login-submit">
                            Sign In
                        </button>

                    </form>

                    <p class="login-register">
                        Don't have an account?
                        <a href="{{ url('/signup') }}">Sign Up</a>
                    </p>

                </div>

            </section>

        </main>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById("password");
            const eyeIcon = document.getElementById("eye-icon");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";

                eyeIcon.innerHTML = `
                    <path d="M3 3l18 18"></path>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"></path>
                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7s-3.5 7-10 7c-1.4 0-2.7-.3-3.8-.8"></path>
                    <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7"></path>
                `;
            } else {
                passwordInput.type = "password";

                eyeIcon.innerHTML = `
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                `;
            }
        }
    </script>

</body>
</html>
