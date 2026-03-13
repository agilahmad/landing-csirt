<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — MK-CSIRT Admin</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --primary: #2563EB;
            --primary-hover: #1D4ED8;
            --primary-light: #EFF6FF;
            --primary-mid: #BFDBFE;
            --accent: #0EA5E9;
            --bg: #F8FAFC;
            --bg-alt: #F1F5F9;
            --border: #E2E8F0;
            --text-dark: #0F172A;
            --text-mid: #334155;
            --text-muted: #64748B;
            --text-light: #94A3B8;
            --shadow: 0 1px 3px rgba(0, 0, 0, .08), 0 1px 2px rgba(0, 0, 0, .06);
            --shadow-lg: 0 10px 40px rgba(0, 0, 0, .09);
            --shadow-xl: 0 24px 64px rgba(0, 0, 0, .1);
            --red: #EF4444;
            --green: #10B981;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* ── Background decoration ── */
        .login-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 70% 60% at 10% 20%, rgba(37, 99, 235, .07) 0%, transparent 65%),
                radial-gradient(ellipse 50% 70% at 90% 80%, rgba(14, 165, 233, .05) 0%, transparent 60%);
        }

        .login-grid {
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 48px 48px;
            opacity: .5;
            mask-image: radial-gradient(ellipse 80% 80% at 50% 50%, black 30%, transparent 100%);
        }

        /* ── Wrap ── */
        .login-wrap {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 460px;
            padding: 24px;
            animation: fadeUp .6s ease both;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Brand ── */
        .login-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 28px;
        }

        .login-brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(37, 99, 235, .25);
            flex-shrink: 0;
        }

        .login-brand-icon svg {
            width: 24px;
            height: 24px;
            stroke: #fff;
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .login-brand-text strong {
            display: block;
            font-size: 17px;
            font-weight: 900;
            color: var(--text-dark);
            letter-spacing: -.3px;
            line-height: 1.2;
        }

        .login-brand-text span {
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .login-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-left: auto;
            padding: 8px 14px;
            background: #fff;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: 1.5px solid var(--border);
            border-radius: 9px;
            transition: all .2s;
            flex-shrink: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .login-back-btn:hover {
            color: var(--primary);
            border-color: var(--primary);
            background: var(--primary-light);
        }

        .login-back-btn svg {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Card ── */
        .login-card {
            background: #fff;
            border: 1.5px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: var(--shadow-xl);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 24px 24px 0 0;
        }

        /* ── Status bar ── */
        .login-status-bar {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ECFDF5;
            border: 1.5px solid #A7F3D0;
            border-radius: 10px;
            padding: 9px 14px;
            margin-bottom: 28px;
        }

        .login-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
            flex-shrink: 0;
            animation: pulse 2s ease infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, .4);
            }

            50% {
                box-shadow: 0 0 0 5px rgba(16, 185, 129, 0);
            }
        }

        .login-status-bar span {
            font-size: 11px;
            font-weight: 700;
            color: #065F46;
            letter-spacing: 1.2px;
        }

        /* ── Header ── */
        .login-card-header {
            margin-bottom: 28px;
        }

        .login-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--text-dark);
            letter-spacing: -.5px;
            margin-bottom: 6px;
        }

        .login-sub {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ── Alerts ── */
        .login-error {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            background: #FEF2F2;
            border: 1.5px solid #FECACA;
            border-radius: 12px;
            padding: 13px 16px;
            margin-bottom: 20px;
        }

        .login-error svg {
            width: 15px;
            height: 15px;
            stroke: var(--red);
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .login-error span {
            font-size: 13px;
            color: #991B1B;
            font-weight: 600;
            line-height: 1.5;
        }

        .login-success-msg {
            background: #ECFDF5;
            border: 1.5px solid #A7F3D0;
            border-radius: 12px;
            padding: 13px 16px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #065F46;
            font-weight: 600;
        }

        /* ── Form ── */
        .login-form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 20px;
        }

        .login-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .login-input-wrap {
            position: relative;
        }

        .login-input-icon {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            pointer-events: none;
        }

        .login-input-icon svg {
            width: 16px;
            height: 16px;
            stroke: var(--text-light);
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: stroke .2s;
        }

        .login-input {
            width: 100%;
            padding: 11px 14px 11px 42px;
            border: 1.5px solid var(--border);
            border-radius: 11px;
            font-size: 14px;
            color: var(--text-dark);
            background: var(--bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            outline: none;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }

        .login-input::placeholder {
            color: var(--text-light);
        }

        .login-input:focus {
            border-color: var(--primary);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .login-input:focus~.login-input-icon svg,
        .login-input-wrap:focus-within .login-input-icon svg {
            stroke: var(--primary);
        }

        .login-input.is-invalid {
            border-color: var(--red);
        }

        .login-input.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, .1);
        }

        .login-toggle-pw {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            padding: 3px;
            display: flex;
            align-items: center;
            color: var(--text-light);
            transition: color .2s;
        }

        .login-toggle-pw:hover {
            color: var(--text-muted);
        }

        .login-toggle-pw svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Remember row ── */
        .login-row {
            display: flex;
            align-items: center;
            margin-bottom: 24px;
        }

        .login-remember {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .login-remember input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
            border-radius: 4px;
        }

        .login-remember span {
            font-size: 13px;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ── Submit button ── */
        .login-btn {
            width: 100%;
            padding: 13px 20px;
            background: var(--primary);
            color: #fff;
            border: none;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 800;
            font-family: 'Plus Jakarta Sans', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            transition: background .2s, transform .15s, box-shadow .2s;
            letter-spacing: -.1px;
        }

        .login-btn:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37, 99, 235, .32);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .login-btn:disabled {
            opacity: .6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .login-btn svg {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        /* ── Footer ── */
        .login-footer {
            margin-top: 28px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .login-footer span {
            font-size: 11px;
            color: var(--text-light);
            font-weight: 600;
            letter-spacing: .5px;
        }

        .login-footer-dot {
            width: 3px;
            height: 3px;
            border-radius: 50%;
            background: var(--text-light);
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 28px 20px;
            }

            .login-wrap {
                padding: 16px;
            }
        }
    </style>
</head>

<body>
    <div class="login-bg"></div>
    <div class="login-grid"></div>
    <div class="login-wrap">

        <div class="login-brand">
            <div class="login-brand-icon">
                <svg viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                </svg>
            </div>
            <div class="login-brand-text">
                <strong>MK-CSIRT</strong>
                <span>Mahkamah Konstitusi RI · Admin Panel</span>
            </div>
            <a href="{{route('home')}}" class="login-back-btn">
                <svg viewBox="0 0 24 24">
                    <path d="M19 12H5M12 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        <div class="login-card">
            <div class="login-status-bar">
                <span class="login-status-dot"></span>
                <span>SISTEM AKTIF · PANEL ADMIN</span>
            </div>

            <div class="login-card-header">
                <h1 class="login-title">Masuk ke Dashboard</h1>
                <p class="login-sub">Gunakan akun yang memiliki izin untuk mengelola konten dan menu pada sistem.</p>
            </div>

            @if ($errors->any())
                <div class="login-error">
                    <svg viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="12" y1="8" x2="12" y2="12" />
                        <circle cx="12" cy="16" r="1" />
                    </svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            @if (session('status'))
                <div class="login-success-msg">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="login-form-group">
                    <label class="login-label" for="email">Alamat Email</label>
                    <div class="login-input-wrap">
                        <input type="email" id="email" name="email"
                            class="login-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                            placeholder="nama@example.com" value="{{ old('email') }}" autocomplete="email" autofocus>
                        <div class="login-input-icon">
                            <svg viewBox="0 0 24 24">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="login-form-group" style="margin-bottom: 20px;">
                    <label class="login-label" for="password">Password</label>
                    <div class="login-input-wrap">
                        <input type="password" id="password" name="password"
                            class="login-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="••••••••" autocomplete="current-password">
                        <div class="login-input-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                        </div>
                        <button type="button" class="login-toggle-pw" id="togglePw" aria-label="Toggle password">
                            <svg id="eyeIcon" viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="login-row">
                    <label class="login-remember">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="login-btn" id="loginBtn">
                    <svg viewBox="0 0 24 24">
                        <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                        <polyline points="10 17 15 12 10 7" />
                        <line x1="15" y1="12" x2="3" y2="12" />
                    </svg>
                    Masuk ke Sistem
                </button>
            </form>

            <div class="login-footer">
                <span>MK-CSIRT</span>
                <div class="login-footer-dot"></div>
                <span>{{ date('Y') }}</span>
            </div>
        </div>

    </div>

    <script>
        var pw = document.getElementById('password');
        var eyeIcon = document.getElementById('eyeIcon');
        var eyeOpen = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>';
        var eyeClosed =
            '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>';

        document.getElementById('togglePw').addEventListener('click', function() {
            var hidden = pw.type === 'password';
            pw.type = hidden ? 'text' : 'password';
            eyeIcon.innerHTML = hidden ? eyeClosed : eyeOpen;
        });

        document.getElementById('loginForm').addEventListener('submit', function() {
            var btn = document.getElementById('loginBtn');
            btn.disabled = true;
            btn.innerHTML =
                '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="animation:spin 1s linear infinite"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Memverifikasi...';
        });
    </script>
</body>

</html>
