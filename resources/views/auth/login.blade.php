<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | AEvent</title>

    <!-- Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >
</head>

<body>

    <div class="login-page">

        <main class="login-container">

            <!-- Brand -->
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-icon">A</span>

                <span class="brand-name">
                    A<span>Event</span>
                </span>
            </a>

            <div class="brand-caption">
                YOUR EVENTS, SIMPLIFIED
            </div>


            <!-- Login Heading -->
            <section class="login-heading">
                <span class="eyebrow">WELCOME BACK</span>

                <h1>Sign in to your account</h1>

                <p>
                    Enter your details below to continue to AEvent.
                </p>
            </section>


            <!-- Session Message -->
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif


            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Unable to sign in</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email">Email address</label>

                    <div class="input-wrapper">
                        <svg
                            class="input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            aria-hidden="true"
                        >
                            <rect
                                x="3"
                                y="5"
                                width="18"
                                height="14"
                                rx="3"
                                stroke="currentColor"
                                stroke-width="1.7"
                            />

                            <path
                                d="M4 7L12 13L20 7"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="you@example.com"
                            autocomplete="email"
                            required
                            autofocus
                        >
                    </div>
                </div>


                <!-- Password -->
                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-wrapper">
                        <svg
                            class="input-icon"
                            viewBox="0 0 24 24"
                            fill="none"
                            aria-hidden="true"
                        >
                            <rect
                                x="5"
                                y="10"
                                width="14"
                                height="11"
                                rx="2.5"
                                stroke="currentColor"
                                stroke-width="1.7"
                            />

                            <path
                                d="M8 10V7a4 4 0 0 1 8 0v3"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />

                            <circle
                                cx="12"
                                cy="15"
                                r="1"
                                fill="currentColor"
                            />
                        </svg>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            id="togglePassword"
                            aria-label="Show password"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                aria-hidden="true"
                            >
                                <path
                                    d="M2.5 12S6 5.5 12 5.5
                                       21.5 12 21.5 12
                                       18 18.5 12 18.5
                                       2.5 12 2.5 12Z"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linejoin="round"
                                />

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="3"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                />
                            </svg>
                        </button>
                    </div>
                </div>


                <!-- Remember Me -->
                <div class="form-options">
                    <label class="remember-option">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >

                        <span>Remember me</span>
                    </label>
                </div>


                <!-- Submit Button -->
                <button type="submit" class="login-button">
                    <span>Sign in</span>

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        aria-hidden="true"
                    >
                        <path
                            d="M5 12H19M12 5L19 12L12 19"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>

            </form>


            <!-- Security Divider -->
            <div class="login-divider">
                <span></span>
                <p>SECURE ACCESS</p>
                <span></span>
            </div>


            <!-- Security Information -->
            <div class="security-note">
                <div class="security-icon">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        aria-hidden="true"
                    >
                        <path
                            d="M12 3L19 6V11
                               C19 15.5 16 19 12 21
                               C8 19 5 15.5 5 11V6L12 3Z"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />

                        <path
                            d="M9 12L11 14L15 10"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </div>

                <div>
                    <strong>Your account, protected.</strong>

                    <p>
                        Sign in using your registered account credentials.
                    </p>
                </div>
            </div>


            <!-- Footer -->
            <footer class="login-footer">
                <p>© {{ date('Y') }} AEvent</p>

                <span>Event Management Platform</span>
            </footer>

        </main>

    </div>


    <!-- Password Visibility Toggle -->
    <script>
        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {
            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            this.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );
        });
    </script>

</body>

</html>