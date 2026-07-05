<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} - Log in</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;
        }

        .login-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        @media (max-width: 900px) {
            .login-shell { grid-template-columns: 1fr; }
            .login-brand-panel { display: none; }
        }

        /* ---------- Left brand panel ---------- */
        .login-brand-panel {
            background: linear-gradient(160deg, #4338ca 0%, #6366f1 60%, #818cf8 100%);
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 3.5rem;
            position: relative;
            overflow: hidden;
        }
        .login-brand-panel::before {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            top: -80px;
            right: -80px;
        }
        .login-brand-panel::after {
            content: "";
            position: absolute;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,.06);
            bottom: -60px;
            left: -60px;
        }
        .login-brand-panel .logo {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-weight: 800;
            font-size: 1.15rem;
            margin-bottom: 3rem;
            position: relative;
            z-index: 2;
        }
        .login-brand-panel .logo .icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(255,255,255,.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }
        .login-brand-panel h1 {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
            max-width: 420px;
        }
        .login-brand-panel p {
            font-size: .95rem;
            opacity: .9;
            max-width: 380px;
            position: relative;
            z-index: 2;
        }
        .login-brand-panel .feature-list {
            margin-top: 2.5rem;
            display: flex;
            flex-direction: column;
            gap: .9rem;
            position: relative;
            z-index: 2;
        }
        .login-brand-panel .feature-list .feature {
            display: flex;
            align-items: center;
            gap: .65rem;
            font-size: .88rem;
            opacity: .95;
        }
        .login-brand-panel .feature-list .feature i {
            background: rgba(255,255,255,.2);
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            flex-shrink: 0;
        }

        /* ---------- Right form panel ---------- */
        .login-form-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
            background: #fff;
        }
        .login-form-inner {
            width: 100%;
            max-width: 360px;
        }
        .login-form-inner .mobile-logo {
            display: none;
            align-items: center;
            gap: .5rem;
            font-weight: 800;
            font-size: 1.1rem;
            color: #4338ca;
            margin-bottom: 1.5rem;
        }
        @media (max-width: 900px) {
            .login-form-inner .mobile-logo { display: flex; }
        }
        .login-form-inner h2 {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: .3rem;
        }
        .login-form-inner .subtitle {
            font-size: .88rem;
            color: #9ca3af;
            margin-bottom: 1.75rem;
        }

        .status-msg {
            background: #ecfdf5;
            color: #065f46;
            padding: .7rem 1rem;
            border-radius: 10px;
            font-size: .85rem;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }

        .field-group { margin-bottom: 1.1rem; }
        .field-group label {
            display: block;
            font-weight: 600;
            font-size: .82rem;
            color: #374151;
            margin-bottom: .35rem;
        }
        .field-group input {
            width: 100%;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: .6rem .85rem;
            font-size: .9rem;
            background: #fafbfc;
            transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }
        .field-group input:focus {
            outline: none;
            border-color: #6366f1;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(99,102,241,.15);
        }
        .field-error {
            color: #ef4444;
            font-size: .78rem;
            margin-top: .35rem;
        }

        .remember-row {
            display: flex;
            align-items: center;
            margin: .9rem 0 1.25rem;
        }
        .remember-row input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #4f46e5;
            margin-right: .5rem;
        }
        .remember-row span {
            font-size: .82rem;
            color: #6b7280;
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #4338ca, #6366f1);
            border: none;
            color: #fff;
            padding: .68rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: .9rem;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(67,56,202,.25);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(67,56,202,.35);
        }

        .forgot-link {
            font-size: .8rem;
            color: #6366f1;
            text-decoration: none;
            font-weight: 600;
            display: block;
            text-align: right;
            margin-bottom: 1.25rem;
        }
        .forgot-link:hover { text-decoration: underline; }

        .login-footer {
            text-align: center;
            margin-top: 1.5rem;
            font-size: .82rem;
            color: #9ca3af;
        }
        .login-footer a {
            color: #4f46e5;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="login-shell">

        <!-- Left brand panel (hidden on mobile) -->
        <div class="login-brand-panel">
            <div class="logo">
                <span class="icon"><i class="bi bi-kanban"></i></span>
                Task Management
            </div>
            <h1>Manage your projects, effortlessly.</h1>
            <p>Track tasks, monitor progress, and keep every project on schedule — all in one place.</p>

            <div class="feature-list">
                <div class="feature"><i class="bi bi-check-lg"></i> Real-time project tracking</div>
                <div class="feature"><i class="bi bi-check-lg"></i> Simple task management</div>
                <div class="feature"><i class="bi bi-check-lg"></i> Clear progress overview</div>
            </div>
        </div>

        <!-- Right form panel -->
        <div class="login-form-panel">
            <div class="login-form-inner">

                <div class="mobile-logo">
                    <span class="icon" style="background:#eef2ff; color:#4338ca; width:32px; height:32px; border-radius:8px; display:flex; align-items:center; justify-content:center;"><i class="bi bi-kanban"></i></span>
                    Task Management
                </div>

                <h2>Welcome back</h2>
                <p class="subtitle">Log in to continue to your dashboard</p>

                @if (session('status'))
                    <div class="status-msg">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="field-group">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="field-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password">
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="remember-row">
                        <label for="remember_me" style="display:flex; align-items:center;">
                            <input id="remember_me" type="checkbox" name="remember">
                            <span>{{ __('Remember me') }}</span>
                        </label>
                    </div>

                    @if (Route::has('password.request'))
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif

                    <button type="submit" class="btn-login">Log in</button>
                </form>

                <div class="login-footer">
                    Don't have an account?
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Sign up</a>
                    @endif
                </div>

            </div>
        </div>

    </div>

</body>
</html>