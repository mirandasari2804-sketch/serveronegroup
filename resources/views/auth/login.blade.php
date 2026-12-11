<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SERVER ONE</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/server-one-icon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --so-primary: #D90429;
            --so-secondary: #EF233C;
            --so-dark-red: #8D001B;
            --so-light-red: #FFF0F2;
            --so-bg: #F8F9FC;
            --so-text: #202124;
            --so-muted: #64748B;
            --so-border: #E2E8F0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #590214;
            background: linear-gradient(135deg, #4A0210 0%, #750318 40%, #8D001B 70%, #A3001F 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            color: var(--so-text);
            overflow-x: hidden;
            position: relative;
        }

        /* Ambient Glow & Wave Background */
        body::before {
            content: '';
            position: absolute;
            top: -20%;
            left: -10%;
            width: 70vw;
            height: 70vw;
            background: radial-gradient(circle, rgba(239, 35, 60, 0.35) 0%, rgba(217, 4, 41, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        body::after {
            content: '';
            position: absolute;
            bottom: -20%;
            right: -10%;
            width: 60vw;
            height: 60vw;
            background: radial-gradient(circle, rgba(217, 4, 41, 0.25) 0%, rgba(141, 0, 27, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        /* Main 2-Column Split Container */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1060px;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-grid {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            align-items: center;
            gap: 2.5rem;
        }

        /* Left Branding Panel */
        .brand-panel {
            padding: 2rem 1.5rem;
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .brand-logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
        }

        .brand-title {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #FFFFFF;
            line-height: 1.1;
            margin-bottom: 0.5rem;
            text-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        }

        .brand-title .brand-accent {
            color: #FFA3AF;
        }

        .brand-tagline {
            font-size: 0.95rem;
            color: #FFE0E4;
            max-width: 380px;
            margin-bottom: 2rem;
            font-weight: 500;
            line-height: 1.4;
        }

        /* 3D Illustration Container */
        .illustration-stage {
            position: relative;
            width: 100%;
            max-width: 360px;
            height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Right Card Container */
        .card-auth {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 2.75rem 2.5rem;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 470px;
            margin: 0 auto;
        }

        .card-logo-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .card-logo-badge .badge-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, #D90429, #EF233C);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            box-shadow: 0 6px 18px rgba(217, 4, 41, 0.35);
            margin-bottom: 0.5rem;
        }

        .card-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--so-text);
            margin-bottom: 0.35rem;
            text-align: center;
            letter-spacing: -0.5px;
        }

        .card-subtitle {
            font-size: 0.88rem;
            color: var(--so-muted);
            text-align: center;
            margin-bottom: 1.75rem;
            line-height: 1.4;
        }

        /* Form Inputs */
        .form-floating-custom {
            position: relative;
            margin-bottom: 1.15rem;
        }

        .input-icon-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon-wrapper .input-icon {
            position: absolute;
            left: 1.1rem;
            color: #94A3B8;
            pointer-events: none;
            width: 18px;
            height: 18px;
            transition: color 0.2s ease;
        }

        .input-auth {
            width: 100%;
            padding: 0.85rem 1rem 0.85rem 2.85rem;
            font-size: 0.92rem;
            font-weight: 500;
            background-color: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 14px;
            color: var(--so-text);
            transition: all 0.2s ease;
            outline: none;
        }

        .input-auth:focus {
            background-color: #FFFFFF;
            border-color: var(--so-primary);
            box-shadow: 0 0 0 4px rgba(217, 4, 41, 0.12);
        }

        .input-auth:focus + .input-icon,
        .input-auth:focus ~ .input-icon {
            color: var(--so-primary);
        }

        .btn-toggle-password {
            position: absolute;
            right: 1rem;
            background: none;
            border: none;
            color: #94A3B8;
            cursor: pointer;
            padding: 0.25rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .btn-toggle-password:hover {
            color: var(--so-primary);
        }

        /* Action Button */
        .btn-auth-submit {
            width: 100%;
            padding: 0.9rem;
            background: linear-gradient(135deg, #D90429 0%, #EF233C 100%);
            color: #FFFFFF;
            font-size: 0.95rem;
            font-weight: 700;
            border: none;
            border-radius: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 8px 24px -4px rgba(217, 4, 41, 0.4);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            margin-top: 1.25rem;
        }

        .btn-auth-submit:hover {
            background: linear-gradient(135deg, #C00424 0%, #D90429 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -4px rgba(217, 4, 41, 0.55);
            color: #FFFFFF;
        }

        .btn-auth-submit:active {
            transform: translateY(0);
        }

        .auth-footer-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.88rem;
            color: var(--so-muted);
        }

        .auth-footer-link a {
            color: var(--so-primary);
            font-weight: 700;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .auth-footer-link a:hover {
            color: var(--so-dark-red);
            text-decoration: underline;
        }

        .form-check-input:checked {
            background-color: var(--so-primary);
            border-color: var(--so-primary);
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .login-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .brand-panel {
                padding: 1rem 0;
            }
            .brand-title {
                font-size: 2rem;
            }
            .illustration-stage {
                height: 180px;
                transform: scale(0.85);
            }
            .card-auth {
                padding: 2.25rem 1.75rem;
            }
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="login-grid">
        <!-- LEFT COLUMN: Server One Red Branding & 3D Server Illustration -->
        <div class="brand-panel">
            <!-- Brand Logo -->
            <div class="brand-logo-container">
                <svg width="68" height="68" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="46" fill="url(#brandGlow)" opacity="0.3"/>
                    <path d="M72 62C77.5 62 82 57.5 82 52C82 46.8 78 42.5 73 42.1C72.4 33.2 65 26 56 26C48.8 26 42.6 30.5 40 37C38.7 36.4 37.4 36 36 36C30.5 36 26 40.5 26 46C26 46.7 26.1 47.4 26.3 48C21.6 49.3 18 53.6 18 58.8C18 65 23 70 29.2 70H72C77.5 70 82 65.5 82 60" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <!-- Server inside cloud -->
                    <rect x="36" y="44" width="28" height="7" rx="2.5" fill="#FFFFFF"/>
                    <circle cx="41" cy="47.5" r="1.5" fill="#D90429"/>
                    <circle cx="45" cy="47.5" r="1.5" fill="#D90429"/>
                    <rect x="36" y="54" width="28" height="7" rx="2.5" fill="#FFFFFF"/>
                    <circle cx="41" cy="57.5" r="1.5" fill="#D90429"/>
                    <circle cx="45" cy="57.5" r="1.5" fill="#D90429"/>
                    <!-- Orbit Ring -->
                    <ellipse cx="50" cy="52" rx="42" ry="14" stroke="#FFA3AF" stroke-width="2.5" stroke-dasharray="6 4" transform="rotate(-15 50 52)"/>
                    <defs>
                        <radialGradient id="brandGlow" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(50 50) scale(46)">
                            <stop stop-color="#FFFFFF"/>
                            <stop offset="1" stop-color="#EF233C" stop-opacity="0"/>
                        </radialGradient>
                    </defs>
                </svg>
            </div>

            <!-- Title & Tagline -->
            <h1 class="brand-title">Server<span class="brand-accent">One</span></h1>
            <p class="brand-tagline">Platform Layanan Telekomunikasi &amp; Pembayaran Digital</p>

            <!-- 3D Isometric Server & Network Badges Illustration -->
            <div class="illustration-stage">
                <svg width="340" height="230" viewBox="0 0 340 230" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Base Neon Pedestal Rings -->
                    <ellipse cx="170" cy="180" rx="100" ry="28" fill="#52000E" opacity="0.6"/>
                    <ellipse cx="170" cy="175" rx="85" ry="22" stroke="#EF233C" stroke-width="3" opacity="0.8"/>
                    <ellipse cx="170" cy="170" rx="70" ry="18" fill="#8D001B" stroke="#FFA3AF" stroke-width="2"/>

                    <!-- 3D Server Tower (Isometric Stack) -->
                    <!-- Bottom Unit -->
                    <path d="M120 120 L170 142 L220 120 L170 98 Z" fill="#FFFFFF"/>
                    <path d="M120 120 L170 142 L170 156 L120 134 Z" fill="#D90429"/>
                    <path d="M170 142 L220 120 L220 134 L170 156 Z" fill="#8D001B"/>
                    <circle cx="140" cy="130" r="2" fill="#52FF00"/>
                    <circle cx="148" cy="133" r="2" fill="#52FF00"/>
                    <line x1="160" y1="138" x2="200" y2="120" stroke="#FFE0E4" stroke-width="2"/>

                    <!-- Middle Unit -->
                    <path d="M120 95 L170 117 L220 95 L170 73 Z" fill="#FFFFFF"/>
                    <path d="M120 95 L170 117 L170 110 L120 88 Z" fill="#D90429"/>
                    <path d="M170 117 L220 95 L220 88 L170 110 Z" fill="#8D001B"/>
                    <circle cx="140" cy="105" r="2" fill="#52FF00"/>
                    <circle cx="148" cy="108" r="2" fill="#52FF00"/>
                    <line x1="160" y1="113" x2="200" y2="95" stroke="#FFE0E4" stroke-width="2"/>

                    <!-- Top Unit -->
                    <path d="M120 70 L170 92 L220 70 L170 48 Z" fill="#FFFFFF"/>
                    <path d="M120 70 L170 92 L170 85 L120 63 Z" fill="#D90429"/>
                    <path d="M170 92 L220 70 L220 63 L170 85 Z" fill="#8D001B"/>
                    <circle cx="140" cy="80" r="2" fill="#52FF00"/>
                    <circle cx="148" cy="83" r="2" fill="#52FF00"/>
                    <line x1="160" y1="88" x2="200" y2="70" stroke="#FFE0E4" stroke-width="2"/>

                    <!-- Floating Badge Left 1: Wi-Fi Signal -->
                    <g transform="translate(48, 85)">
                        <rect width="42" height="42" rx="12" fill="#D90429" fill-opacity="0.85" stroke="#FFA3AF" stroke-width="1.5"/>
                        <path d="M15 26 A8 8 0 0 1 27 26" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                        <path d="M12 22 A13 13 0 0 1 30 22" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                        <circle cx="21" cy="28" r="1.8" fill="#FFFFFF"/>
                    </g>

                    <!-- Floating Badge Left 2: Signal Bars -->
                    <g transform="translate(35, 140)">
                        <rect width="38" height="38" rx="10" fill="#8D001B" fill-opacity="0.9" stroke="#FFA3AF" stroke-width="1.5"/>
                        <rect x="10" y="24" width="3.5" height="5" rx="1" fill="#FFFFFF"/>
                        <rect x="15.5" y="20" width="3.5" height="9" rx="1" fill="#FFFFFF"/>
                        <rect x="21" y="16" width="3.5" height="13" rx="1" fill="#FFFFFF"/>
                        <rect x="26.5" y="12" width="3.5" height="17" rx="1" fill="#FFFFFF"/>
                    </g>

                    <!-- Floating Badge Right 1: Cloud Telecom -->
                    <g transform="translate(250, 85)">
                        <rect width="44" height="44" rx="12" fill="#D90429" fill-opacity="0.85" stroke="#FFA3AF" stroke-width="1.5"/>
                        <path d="M14 26 C14 23.5 16 21.5 18.5 21.5 C19.2 19 21.5 17 24.5 17 C28 17 30.5 19.5 31 22.5 C33.5 22.8 35 24.5 35 27 C35 29.5 33 31 30.5 31 H17 C15 31 14 29.5 14 26 Z" fill="#FFFFFF"/>
                    </g>

                    <!-- Floating Badge Right 2: Shield Security Lock -->
                    <g transform="translate(260, 140)">
                        <rect width="40" height="40" rx="10" fill="#EF233C" fill-opacity="0.9" stroke="#FFFFFF" stroke-width="1.5"/>
                        <path d="M20 12 L28 15 V21 C28 25.5 24.5 29 20 30 C15.5 29 12 25.5 12 21 V15 L20 12 Z" fill="#FFFFFF"/>
                        <circle cx="20" cy="20" r="2" fill="#D90429"/>
                        <rect x="19" y="20" width="2" height="4" fill="#D90429"/>
                    </g>
                </svg>
            </div>
        </div>

        <!-- RIGHT COLUMN: Card Login White -->
        <div class="card-auth">
            <!-- Server One Cloud Server Logo -->
            <div class="card-logo-badge">
                <x-brand-logo variant="light" size="lg" />
            </div>

            <!-- Heading & Subtitle -->
            <h2 class="card-title">Selamat Datang</h2>
            <p class="card-subtitle">Silakan masuk ke akun Anda untuk mengakses Server One.</p>

            <!-- Alerts (Success / Error) -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 rounded-4 px-3 py-2 d-flex align-items-center gap-2 mb-3" style="background-color: #EBFDF2; color: #166534;" role="alert">
                    <i data-lucide="check-circle" style="width: 17px; height: 17px;" class="text-success flex-shrink-0"></i>
                    <div class="small fw-semibold flex-grow-1">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.65rem;"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 px-3 py-2 d-flex align-items-center gap-2 mb-3" style="background-color: #FEF2F2; color: #991B1B;" role="alert">
                    <i data-lucide="alert-circle" style="width: 17px; height: 17px;" class="text-danger flex-shrink-0"></i>
                    <div class="small fw-semibold flex-grow-1">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.65rem;"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 px-3 py-2 mb-3" style="background-color: #FEF2F2; color: #991B1B;" role="alert">
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <!-- Input Email -->
                <div class="form-floating-custom">
                    <div class="input-icon-wrapper">
                        <input type="email" name="email" class="input-auth" placeholder="Alamat Email" value="{{ old('email') }}" required autofocus autocomplete="email">
                        <i data-lucide="mail" class="input-icon"></i>
                    </div>
                </div>

                <!-- Input Password with Eye Toggle -->
                <div class="form-floating-custom">
                    <div class="input-icon-wrapper">
                        <input type="password" name="password" id="loginPasswordInput" class="input-auth" placeholder="Kata Sandi" required autocomplete="current-password" style="padding-right: 2.8rem;">
                        <i data-lucide="lock" class="input-icon"></i>
                        <button type="button" class="btn-toggle-password" id="btnTogglePassword" onclick="togglePasswordVisibility()" title="Tampilkan / Sembunyikan Kata Sandi">
                            <i data-lucide="eye" id="iconEye" style="width: 18px; height: 18px;"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="d-flex align-items-center justify-content-between mb-3 pt-1">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label small text-secondary fw-semibold" for="rememberMe" style="cursor: pointer;">
                            Ingat saya
                        </label>
                    </div>
                    <a href="#" class="small fw-bold text-decoration-none" style="color: var(--so-primary);" onclick="alert('Silakan hubungi administrator atau gunakan email pendaftaran untuk mereset kata sandi.')">
                        Lupa kata sandi?
                    </a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-auth-submit">
                    <i data-lucide="log-in" style="width: 19px; height: 19px;"></i>
                    <span>Masuk ke Akun</span>
                </button>

                <!-- Register Link -->
                <div class="auth-footer-link">
                    Belum memiliki akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePasswordVisibility() {
        const input = document.getElementById('loginPasswordInput');
        const icon = document.getElementById('iconEye');
        if (input.type === 'password') {
            input.type = 'text';
            icon.setAttribute('data-lucide', 'eye-off');
        } else {
            input.type = 'password';
            icon.setAttribute('data-lucide', 'eye');
        }
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }

    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
</script>
</body>
</html>
