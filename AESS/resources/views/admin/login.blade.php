
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NGO Admin Login - AESS</title>

    <link rel="stylesheet" href="{{ asset('assets/adminlogin.css') }}">
</head>

<body>

    <div class="login-container">

        <header class="top-header">

            <div class="system-name">
                AUTISM EARLY SCREENING<br>
                SUPPORT SYSTEM
            </div>

            <a href="{{ url('/') }}" class="back-button">
                ← Back
            </a>

        </header>

        <main class="login-content">

            <div class="login-card">

                <div class="admin-avatar-logo" aria-hidden="true">
                    <svg viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="32" cy="32" r="30" fill="#eef1ff" stroke="#7785e8" stroke-width="2.5"/>
                        <circle cx="32" cy="24" r="10.5" fill="#7785e8"/>
                        <path d="M14.5 51.5C16.8 42.6 23.4 37.5 32 37.5C40.6 37.5 47.2 42.6 49.5 51.5" fill="#7785e8"/>
                    </svg>
                </div>

                <h1>Admin Login</h1>

                <p class="subtitle">
                    NGO Administrator
                </p>

                @if ($errors->any())
                    <div class="error-message">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}">

                    @csrf

                    <div class="form-group">

                        <label for="username">Username</label>

                        <div class="input-wrapper">

                            <span class="input-icon">♙</span>

                            <input
                                type="text"
                                id="username"
                                name="username"
                                placeholder="Username"
                                value="{{ old('username') }}"
                                required
                                autocomplete="username"
                            >

                        </div>

                    </div>

                    <div class="form-group">

                        <label for="password">Password</label>

                        <div class="input-wrapper">

                            <span class="input-icon">♙</span>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Password"
                                required
                                autocomplete="current-password"
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword()"
                                aria-label="Show or hide password"
                            >
                                ◉
                            </button>

                        </div>

                    </div>

                    <button type="submit" class="login-button">
                        Sign In
                    </button>

                </form>

            </div>

        </main>

    </div>

    <script>
        function togglePassword() {

            const passwordInput = document.getElementById("password");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }

        }
    </script>

</body>
</html>
