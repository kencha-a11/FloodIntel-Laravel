<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FloodIntel | Account Login</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>

    <main class="auth-page">

        <div class="auth-container">

            <section class="auth-brand-panel">

                <div class="auth-brand">
                    FloodIntel
                    <span>Flood Monitoring and Reporting System</span>
                </div>

                <div class="auth-brand-content">
                    <h1>Stay informed.<br>Respond effectively.</h1>

                    <p>
                        A centralized platform for flood monitoring,
                        field reporting, barangay coordination, and
                        municipal disaster response.
                    </p>
                </div>

                <div class="auth-brand-footer">
                    Apalit, Pampanga | FloodIntel
                </div>

            </section>

            <section class="auth-form-panel">

                <div class="auth-heading">
                    <h2>Welcome Back</h2>
                    <p>Sign in to access your FloodIntel account.</p>
                </div>

                @if ($errors->any())
                    <div class="auth-alert">
                        <strong>Unable to sign in.</strong>

                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('login.submit') }}"
                      id="login-form">

                    @csrf

                    <div class="auth-field">
                        <label for="email">Email Address</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            autocomplete="username"
                            required
                            autofocus
                        >
                    </div>

                    <div class="auth-field">
                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <label class="auth-remember">
                        <input type="checkbox" name="remember" value="1">
                        <span>Remember me</span>
                    </label>

                    <button type="submit" class="auth-submit">
                        Sign In
                    </button>

                </form>

                <div class="auth-divider">Or use a test account</div>

                <p class="quick-login-heading">Quick Login</p>

                <div class="quick-login-list">

                    <button
                        type="button"
                        class="quick-login"
                        data-email="fieldreporter@example.com"
                        data-password="password">
                        Field Reporter
                    </button>

                    <button
                        type="button"
                        class="quick-login"
                        data-email="bdrrmo@example.com"
                        data-password="password">
                        BDRRMO Officer
                    </button>

                    <button
                        type="button"
                        class="quick-login"
                        data-email="mdrrmo@example.com"
                        data-password="password">
                        MDRRMO Officer
                    </button>

                </div>

            </section>

        </div>

    </main>

    <script>
        document.querySelectorAll('.quick-login').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('email').value = btn.dataset.email;
                document.getElementById('password').value = btn.dataset.password;
                document.getElementById('login-form').submit();
            });
        });
    </script>

</body>
</html>
