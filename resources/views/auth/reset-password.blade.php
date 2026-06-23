<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — JDIH DPRD Kab. Tanah Datar</title>
    @vite(['resources/css/app.css'])
    <style>
        body.reset-page {
            min-height: 100vh;
            margin: 0;
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #F8FAFC;
            background: #07140f;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }

        .reset-background {
            position: absolute;
            inset: 0;
            background-image: url('{{ asset('image/istano.jpg') }}');
            background-size: cover;
            background-position: center;
            filter: blur(14px) brightness(0.58);
            transform: scale(1.05);
            z-index: 0;
        }

        .reset-background::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(5, 22, 13, 0.30) 0%, rgba(5, 20, 14, 0.88) 100%);
        }

        .reset-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 520px;
        }

        .reset-card {
            background: rgba(8, 23, 21, 0.86);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.36);
            border-radius: 32px;
            padding: 40px 36px;
            backdrop-filter: blur(18px);
        }

        .reset-header {
            margin-bottom: 24px;
        }

        .reset-title {
            margin: 0;
            font-size: 26px;
            color: #FFFFFF;
            line-height: 1.1;
        }

        .reset-subtitle {
            margin: 10px 0 0;
            color: #C8D2D8;
            font-size: 15px;
            line-height: 1.75;
        }

        .reset-field {
            margin-bottom: 18px;
        }

        .reset-field label {
            display: block;
            margin-bottom: 8px;
            color: #B8C2C8;
            font-size: 13px;
            font-weight: 500;
        }

        .reset-field input {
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

        .reset-field input::placeholder {
            color: rgba(248, 250, 252, 0.55);
        }

        .reset-field input:focus {
            border-color: rgba(96, 165, 250, 0.65);
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.12);
            background: rgba(255, 255, 255, 0.12);
        }

        .reset-button {
            width: 100%;
            border: none;
            border-radius: 16px;
            background: linear-gradient(135deg, #2563EB, #4F46E5);
            color: #FFFFFF;
            font-size: 15px;
            font-weight: 600;
            padding: 14px 18px;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(79, 70, 229, 0.20);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .reset-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 32px rgba(79, 70, 229, 0.28);
        }

        .reset-note {
            margin-top: 18px;
            text-align: center;
            color: rgba(248, 250, 252, 0.65);
            font-size: 12px;
        }

        .reset-message {
            border-radius: 20px;
            padding: 16px 18px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .reset-message.error {
            background: rgba(248, 113, 113, 0.12);
            border: 1px solid rgba(248, 113, 113, 0.24);
            color: #FCA5A5;
        }

        .reset-message.success {
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.24);
            color: #BAE6FD;
        }

        @media (max-width: 540px) {
            .reset-card {
                padding: 28px 22px;
                border-radius: 28px;
            }
        }
    </style>
</head>
<body class="reset-page">
    <div class="reset-background"></div>
    <div class="reset-container">
        <div class="reset-card">
            <div class="reset-header">
                <h1 class="reset-title">Reset Password</h1>
                <p class="reset-subtitle">Masukkan password baru untuk akun Anda. Pastikan password kuat dan mudah diingat.</p>
            </div>

            @if($errors->any())
                <div class="reset-message error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('status'))
                <div class="reset-message success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="reset-field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" placeholder="admin@jdih.go.id">
                </div>

                <div class="reset-field">
                    <label for="password">Password Baru</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Masukkan password baru">
                </div>

                <div class="reset-field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password baru">
                </div>

                <button type="submit" class="reset-button">Atur Ulang Password</button>
            </form>

            <p class="reset-note">Jika Anda belum membuat kata kunci lupa password di profil, kembali ke pengaturan profil dan buat kata kunci terlebih dahulu.</p>
        </div>
    </div>
</body>
</html>
