<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — JDIH DPRD Kab. Tanah Datar</title>
    @vite(['resources/css/app.css'])
    <style>
        body.forgot-page {
            min-height: 100vh;
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #F8FAFC;
            background: #07140f;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .forgot-background {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('image/istano.jpg') }}');
            background-size: cover;
            background-position: center;
            filter: blur(14px) brightness(0.55);
            transform: scale(1.05);
            z-index: 0;
        }

        .forgot-background::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(5, 22, 13, 0.30) 0%, rgba(5, 20, 14, 0.85) 100%);
        }

        .forgot-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
        }

        .forgot-card {
            backdrop-filter: blur(20px);
            background: rgba(10, 26, 23, 0.82);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.38);
            border-radius: 32px;
            padding: 38px 36px;
        }

        .forgot-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 28px;
        }

        .forgot-logo {
            width: 56px;
            height: 56px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.16);
            display: grid;
            place-items: center;
        }

        .forgot-logo img {
            width: 34px;
            height: 34px;
            object-fit: contain;
        }

        .forgot-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: #F8FAFC;
        }

        .forgot-subtitle {
            margin: 6px 0 0;
            color: #C8D2D8;
            font-size: 14px;
            line-height: 1.75;
        }

        .forgot-card h2 {
            margin: 0 0 8px;
            font-size: 22px;
            color: #FFFFFF;
        }

        .forgot-card p.lead {
            margin: 0 0 24px;
            color: #CBD5E1;
            line-height: 1.8;
        }

        .forgot-field {
            margin-bottom: 18px;
        }

        .forgot-field label {
            display: block;
            margin-bottom: 8px;
            color: #C8D2D8;
            font-size: 13px;
            font-weight: 500;
        }

        .forgot-field input {
            width: 100%;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.08);
            color: #F8FAFC;
            outline: none;
            transition: all 0.2s ease;
        }

        .forgot-field input::placeholder {
            color: rgba(248, 250, 252, 0.55);
        }

        .forgot-field input:focus {
            border-color: rgba(96, 165, 250, 0.65);
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.12);
            background: rgba(255, 255, 255, 0.12);
        }

        .forgot-action {
            display: flex;
            flex-direction: column;
            gap: 16px;
            margin-top: 20px;
        }

        .forgot-action button {
            width: 100%;
            border-radius: 16px;
            border: none;
            background: linear-gradient(135deg, #2563EB, #4F46E5);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 600;
            padding: 14px 18px;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 14px 28px rgba(79, 70, 229, 0.20);
        }

        .forgot-action button:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 32px rgba(79, 70, 229, 0.28);
        }

        .forgot-note {
            text-align: center;
            color: rgba(248, 250, 252, 0.65);
            font-size: 12px;
            margin-top: 18px;
        }

        .forgot-error {
            border: 1px solid rgba(248, 113, 113, 0.30);
            background: rgba(248, 113, 113, 0.12);
            color: #FCA5A5;
            border-radius: 18px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        @media (max-width: 540px) {
            .forgot-card {
                padding: 28px 22px;
                border-radius: 28px;
            }
        }
    </style>
</head>
<body class="forgot-page">
    <div class="forgot-background"></div>
    <div class="forgot-container">
        <div class="forgot-card">
            <div class="forgot-header">
                <div class="forgot-logo">
                    <img src="{{ asset('image/logo/Kabupaten Tanah Datar-logobase.net.svg') }}" alt="Logo JDIH DPRD">
                </div>
                <div>
                    <h1 class="forgot-title">Lupa Password</h1>
                    <p class="forgot-subtitle">Masukkan email dan kata kunci yang Anda simpan di pengaturan profil untuk menerima tautan reset password.</p>
                </div>
            </div>

            <h2>Reset Kata Sandi</h2>
            <p class="lead">Jika email dan kata kunci Anda cocok, Anda akan langsung diarahkan ke halaman reset password.</p>

            @if($errors->any())
                <div class="forgot-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('status'))
                <div class="forgot-error" style="background: rgba(56, 189, 248, 0.15); border-color: rgba(56, 189, 248, 0.30); color: #BAE6FD;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <div class="forgot-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@jdih.go.id">
                </div>

                <div class="forgot-field">
                    <label for="password_reset_keyword">Kata Kunci Lupa Password</label>
                    <input id="password_reset_keyword" type="text" name="password_reset_keyword" value="{{ old('password_reset_keyword') }}" required placeholder="Masukkan kata kunci Anda">
                </div>

                <div class="forgot-action">
                    <button type="submit">Kirim Tautan Reset</button>
                </div>
            </form>

            <p class="forgot-note">Jika Anda belum menyiapkan kata kunci, silakan perbarui pengaturan profil terlebih dahulu.</p>
        </div>
    </div>
</body>
</html>
