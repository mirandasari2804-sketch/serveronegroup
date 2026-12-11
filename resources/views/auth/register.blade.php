<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - SERVER ONE</title>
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

        .register-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1060px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-grid {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            align-items: center;
            gap: 2.5rem;
        }

        .brand-panel {
            padding: 2rem 1.5rem;
            color: #FFFFFF;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .brand-title {
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #FFFFFF;
            line-height: 1.1;
            margin-bottom: 0.5rem;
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

        .card-auth {
            background: #FFFFFF;
            border-radius: 28px;
            padding: 2.5rem;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.4), 0 0 0 1px rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        .card-logo-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .card-logo-badge .badge-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #D90429, #EF233C);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            box-shadow: 0 6px 18px rgba(217, 4, 41, 0.35);
            margin-bottom: 0.4rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--so-text);
            margin-bottom: 0.25rem;
            text-align: center;
            letter-spacing: -0.5px;
        }

        .card-subtitle {
            font-size: 0.85rem;
            color: var(--so-muted);
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-floating-custom {
            position: relative;
            margin-bottom: 0.9rem;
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
            width: 17px;
            height: 17px;
            transition: color 0.2s ease;
        }

        .input-auth {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.85rem;
            font-size: 0.9rem;
            font-weight: 500;
            background-color: #F8FAFC;
            border: 1.5px solid #E2E8F0;
            border-radius: 12px;
            color: var(--so-text);
            transition: all 0.2s ease;
            outline: none;
        }

        .input-auth:focus {
            background-color: #FFFFFF;
            border-color: var(--so-primary);
            box-shadow: 0 0 0 4px rgba(217, 4, 41, 0.12);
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
        }

        .btn-auth-submit {
            width: 100%;
            padding: 0.85rem;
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
            transition: all 0.25s ease;
            margin-top: 1rem;
        }

        .btn-auth-submit:hover {
            background: linear-gradient(135deg, #C00424 0%, #D90429 100%);
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -4px rgba(217, 4, 41, 0.55);
            color: #FFFFFF;
        }

        .auth-footer-link {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.88rem;
            color: var(--so-muted);
        }

        .auth-footer-link a {
            color: var(--so-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .auth-footer-link a:hover {
            text-decoration: underline;
        }

        .form-check-input:checked {
            background-color: var(--so-primary);
            border-color: var(--so-primary);
        }

        @media (max-width: 991.98px) {
            .register-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
            .brand-panel {
                padding: 1rem 0;
            }
            .brand-title {
                font-size: 2rem;
            }
            .card-auth {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="register-wrapper">
    <div class="register-grid">
        <!-- LEFT COLUMN: Server One Red Branding -->
        <div class="brand-panel">
            <div class="brand-logo-container mb-3">
                <svg width="68" height="68" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="50" cy="50" r="46" fill="#FFFFFF" fill-opacity="0.1"/>
                    <path d="M72 62C77.5 62 82 57.5 82 52C82 46.8 78 42.5 73 42.1C72.4 33.2 65 26 56 26C48.8 26 42.6 30.5 40 37C38.7 36.4 37.4 36 36 36C30.5 36 26 40.5 26 46C26 46.7 26.1 47.4 26.3 48C21.6 49.3 18 53.6 18 58.8C18 65 23 70 29.2 70H72C77.5 70 82 65.5 82 60" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <rect x="36" y="44" width="28" height="7" rx="2.5" fill="#FFFFFF"/>
                    <circle cx="41" cy="47.5" r="1.5" fill="#D90429"/>
                    <circle cx="45" cy="47.5" r="1.5" fill="#D90429"/>
                    <rect x="36" y="54" width="28" height="7" rx="2.5" fill="#FFFFFF"/>
                    <circle cx="41" cy="57.5" r="1.5" fill="#D90429"/>
                    <circle cx="45" cy="57.5" r="1.5" fill="#D90429"/>
                    <ellipse cx="50" cy="52" rx="42" ry="14" stroke="#FFA3AF" stroke-width="2.5" stroke-dasharray="6 4" transform="rotate(-15 50 52)"/>
                </svg>
            </div>

            <h1 class="brand-title">Server<span class="brand-accent">One</span></h1>
            <p class="brand-tagline">Bergabung sekarang untuk kemudahan isi ulang pulsa &amp; aktivasi paket data instan.</p>

            <div class="d-none d-lg-flex flex-column gap-3 text-start w-100 max-w-sm mt-3" style="max-width: 320px;">
                <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15);">
                    <div class="rounded-circle bg-white text-danger d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; flex-shrink: 0;">
                        <i data-lucide="zap" style="width: 18px; height: 18px; color: #D90429;"></i>
                    </div>
                    <div>
                        <div class="fw-bold small text-white">Transaksi Real-time</div>
                        <div class="text-xs" style="color: #FFE0E4; font-size: 0.75rem;">Aktivasi kuota dalam hitungan detik</div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 p-3 rounded-4" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15);">
                    <div class="rounded-circle bg-white text-danger d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; flex-shrink: 0;">
                        <i data-lucide="shield-check" style="width: 18px; height: 18px; color: #D90429;"></i>
                    </div>
                    <div>
                        <div class="fw-bold small text-white">QRIS Dinamis Otomatis</div>
                        <div class="text-xs" style="color: #FFE0E4; font-size: 0.75rem;">Bebas biaya admin &amp; terenkripsi</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Card Register White -->
        <div class="card-auth">
            <div class="card-logo-badge">
                <x-brand-logo variant="light" size="lg" />
            </div>

            <h2 class="card-title">Daftar Akun Baru</h2>
            <p class="card-subtitle">Lengkapi formulir berikut untuk membuat akun Server One.</p>

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 rounded-4 px-3 py-2 mb-3" style="background-color: #FEF2F2; color: #991B1B;" role="alert">
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" style="padding: 0.65rem;"></button>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <!-- Nama Lengkap -->
                <div class="form-floating-custom">
                    <div class="input-icon-wrapper">
                        <input type="text" name="name" class="input-auth" placeholder="Nama Lengkap" value="{{ old('name') }}" required autofocus>
                        <i data-lucide="user" class="input-icon"></i>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-floating-custom">
                    <div class="input-icon-wrapper">
                        <input type="email" name="email" class="input-auth" placeholder="Alamat Email" value="{{ old('email') }}" required>
                        <i data-lucide="mail" class="input-icon"></i>
                    </div>
                </div>

                <!-- Nomor HP -->
                <div class="form-floating-custom">
                    <div class="input-icon-wrapper">
                        <input type="tel" name="phone" class="input-auth" placeholder="Nomor Handphone (08...)" value="{{ old('phone') }}" required>
                        <i data-lucide="phone" class="input-icon"></i>
                    </div>
                </div>

                <!-- Password -->
                <div class="form-floating-custom">
                    <div class="input-icon-wrapper">
                        <input type="password" name="password" id="registerPassword" class="input-auth" placeholder="Kata Sandi (minimal 8 karakter)" required style="padding-right: 2.8rem;">
                        <i data-lucide="lock" class="input-icon"></i>
                        <button type="button" class="btn-toggle-password" onclick="togglePass('registerPassword', 'eye1')">
                            <i data-lucide="eye" id="eye1" style="width: 17px; height: 17px;"></i>
                        </button>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="form-floating-custom">
                    <div class="input-icon-wrapper">
                        <input type="password" name="password_confirmation" id="registerPasswordConfirm" class="input-auth" placeholder="Ulangi Kata Sandi" required style="padding-right: 2.8rem;">
                        <i data-lucide="shield-check" class="input-icon"></i>
                        <button type="button" class="btn-toggle-password" onclick="togglePass('registerPasswordConfirm', 'eye2')">
                            <i data-lucide="eye" id="eye2" style="width: 17px; height: 17px;"></i>
                        </button>
                    </div>
                </div>

                <!-- Terms Checkbox -->
                <div class="form-check mb-3 mt-2">
                    <input class="form-check-input" type="checkbox" name="terms" id="agreeTerms" required checked>
                    <label class="form-check-label small text-secondary" for="agreeTerms">
                        Saya menyetujui <a href="#" class="text-decoration-none fw-semibold" style="color: var(--so-primary);">Syarat &amp; Ketentuan</a> Server One.
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-auth-submit">
                    <i data-lucide="user-plus" style="width: 18px; height: 18px;"></i>
                    <span>Daftar Sekarang</span>
                </button>

                <!-- Back to Login -->
                <div class="auth-footer-link">
                    Sudah memiliki akun? <a href="{{ route('login') }}">Masuk ke Akun</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function togglePass(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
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
