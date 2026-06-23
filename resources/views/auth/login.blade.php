<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — JDIH DPRD Kab. Tanah Datar</title>
    @vite(['resources/css/app.css'])
    <style>
        body.login-page {
            min-height: 100vh;
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #F7FAFC;
            background: #07140f;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-background {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('image/istano.jpg') }}');
            background-size: cover;
            background-position: center;
            filter: blur(14px) brightness(0.55);
            transform: scale(1.05);
            z-index: 0;
        }

        .login-background::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(5, 22, 13, 0.30) 0%, rgba(5, 20, 14, 0.80) 100%);
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 460px;
        }

        .login-card {
            backdrop-filter: blur(20px);
            background: rgba(8, 20, 16, 0.76);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.40);
            border-radius: 32px;
            padding: 36px 32px;
            overflow: hidden;
        }

        .login-panel-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .login-brand-logo {
            width: 42px;
            height: 42px;
            object-fit: contain;
        }

        .login-brand-icon {
            width: 64px;
            height: 64px;
            border-radius: 24px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #F8FAFC;
            font-weight: 700;
            font-size: 22px;
            letter-spacing: 0.02em;
        }

        .login-brand-title {
            margin: 0;
            font-size: 24px;
            line-height: 1.1;
            color: #F8FAFC;
        }

        .login-brand-subtitle {
            margin: 6px 0 0;
            color: #B8C2C8;
            font-size: 14px;
            line-height: 1.65;
        }

        .login-card h2 {
            margin: 0 0 8px;
            font-size: 22px;
            color: #FFFFFF;
        }

        .login-card p.lead {
            margin: 0 0 24px;
            color: #C8D2D8;
            line-height: 1.7;
        }

        .login-card label {
            color: #CBD5E1;
            font-size: 13px;
            font-weight: 500;
        }

        .login-card input {
            width: 100%;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            background: rgba(255, 255, 255, 0.08);
            color: #F8FAFC;
            padding: 14px 16px;
            font-size: 14px;
            outline: none;
            transition: all 0.2s ease;
            box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.05);
        }

        .login-card input::placeholder {
            color: rgba(248, 250, 252, 0.55);
        }

        .login-card input:focus {
            border-color: rgba(96, 165, 250, 0.65);
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.12);
            background: rgba(255, 255, 255, 0.12);
        }

        .login-field {
            margin-bottom: 18px;
        }

        .login-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .login-remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #C8D2D8;
            font-size: 13px;
            cursor: pointer;
        }

        .login-remember input {
            width: 16px;
            height: 16px;
            accent-color: #60A5FA;
        }

        .login-forgot {
            color: #A5B4FC;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .login-forgot:hover {
            color: #FFFFFF;
        }

        .login-submit {
            width: 100%;
            border-radius: 16px;
            padding: 14px 18px;
            background: linear-gradient(135deg, #2563EB, #4F46E5);
            border: none;
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 14px 25px rgba(79, 70, 229, 0.20);
        }

        .login-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 30px rgba(79, 70, 229, 0.28);
        }

        .login-footnote {
            margin-top: 18px;
            color: rgba(255, 255, 255, 0.55);
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 520px) {
            .login-card {
                padding: 28px 22px;
                border-radius: 28px;
            }
        }
    </style>
</head>
<body class="login-page">
    <div class="login-background"></div>
    <div class="login-container">
        <div class="login-card">
            <div class="login-panel-header">
                <div class="login-brand-icon">
                    <img src="{{ asset('image/logo/Kabupaten Tanah Datar-logobase.net.svg') }}" alt="JDIH DPRD" class="login-brand-logo">
                </div>
                <div>
                    <h1 class="login-brand-title">JDIH DPRD</h1>
                    <p class="login-brand-subtitle">Login admin untuk mengelola dokumen hukum dan konten resmi.</p>
                </div>
            </div>

            <h2>Masuk ke Dashboard</h2>
            <p class="lead">Gunakan akun admin Anda untuk mengakses panel kontrol Kabupaten Tanah Datar.</p>

            @if($errors->any())
            <div class="mb-4 p-3 rounded-2xl bg-red-600/15 border border-red-500/20 text-sm text-red-100">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="login-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@jdih.go.id">
                </div>

                <div class="login-field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required placeholder="••••••••">
                </div>

                <div class="login-meta">
                    @if (Route::has('password.request'))
                        <a class="login-forgot" href="{{ route('password.request') }}">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="login-submit">Masuk</button>
            </form>

            <p class="login-footnote">&copy; {{ date('Y') }} JDIH DPRD Kabupaten Tanah Datar</p>
        </div>
    </div>
</body>
</html>
