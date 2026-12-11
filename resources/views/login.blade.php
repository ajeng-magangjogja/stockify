<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Stockify</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background: linear-gradient(135deg, #fff0f5, #fce4ec, #f8bbd0);
        }

        .container {
            width: 950px;
            min-height: 570px;
            display: flex;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 20px 60px #c77d9530;
        }

        .left {
            width: 50%;
            padding: 55px 45px;
            color: white;
            background: linear-gradient(145deg, #d989a5, #e9a9bd, #f3c5d4);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left h1 {
            font-size: 38px;
            letter-spacing: 2px;
        }

        .left p {
            line-height: 1.8;
            color: #fff8fa;
        }

        .illustration {
            text-align: center;
            font-size: 85px;
            margin: 30px 0;
        }

        .features {
            line-height: 2.5;
            color: white;
        }

        .right {
            width: 50%;
            padding: 50px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right h2 {
            color: #a94e70;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #a58a94;
            margin-bottom: 28px;
        }

        label {
            display: block;
            color: #805467;
            font-weight: 600;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 1px solid #efd5df;
            border-radius: 10px;
            background: #fff9fb;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #d989a5;
            box-shadow: 0 0 0 3px #fce4ec;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 12px;
            border: none;
            background: transparent;
            color: #b76e8a;
            cursor: pointer;
            font-weight: 600;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 10px;
            color: white;
            background: linear-gradient(90deg, #d989a5, #c76d91);
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            opacity: 0.9;
        }

        .error-message {
            color: #c0395e;
            font-size: 13px;
            margin-top: -13px;
            margin-bottom: 15px;
        }

        .alert-error {
            background: #fff0f3;
            color: #bd4668;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            color: #a58a94;
            font-size: 14px;
        }

        .register-link a {
            color: #c76d91;
            font-weight: bold;
            text-decoration: none;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 25px 0 20px;
            color: #b99aa7;
            font-size: 12px;
            white-space: nowrap;
        }

        .divider::before,
        .divider::after {
            content: "";
            flex: 1;
            height: 1px;
            background: #efd5df;
        }

        .social-login {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
        }

        .social-btn {
            width: 55px;
            height: 50px;
            border: 1px solid #efd5df;
            border-radius: 12px;
            background: #fff9fb;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: 0.3s;
        }

        .social-btn:hover {
            background: #fce4ec;
            border-color: #d989a5;
            transform: translateY(-3px);
        }

        .social-btn svg {
            width: 23px;
            height: 23px;
        }

        .passkey-icon {
            font-size: 23px;
            color: #b76e8a;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            color: #c2a6b1;
            font-size: 12px;
        }

        @media(max-width: 700px) {
            .container {
                flex-direction: column;
            }

            .left, .right {
                width: 100%;
                padding: 35px;
            }

            .left h1 {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left">
        <h1>🌸 STOCKIFY</h1>

        <p>
            Kelola persediaan barang dengan lebih mudah,
            cepat, dan efisien.
        </p>

        <div class="illustration">
            📦 🛍️ 📊
        </div>

        <div class="features">
            ✨ Manajemen stok barang<br>
            🌷 Pantau persediaan<br>
            💗 Kelola bisnis lebih mudah
        </div>
    </div>

    <div class="right">
        <h2>Welcome Back!</h2>

        <p class="subtitle">
            Senang melihatmu kembali 💗
            <br>Silakan login ke akun Stockify.
        </p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
            >

            <label for="password">Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword()"
                    id="toggleButton"
                >
                    Lihat
                </button>
            </div>

            <button type="submit" class="login-btn">
                Login →
            </button>
        </form>

        <div class="register-link">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>

        <div class="divider">
            ATAU MASUK DENGAN
        </div>

        <div class="social-login">

            <!-- Google -->
            <button class="social-btn" type="button"
                    title="Login dengan Google">
                <svg viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.5 0 6.6 1.2 9 3.5l6.7-6.7C35.6 2.5 30.2 0 24 0 14.6 0 6.5 5.4 2.6 13.3l7.9 6.1C12.4 13.6 17.7 9.5 24 9.5Z"/>
                    <path fill="#4285F4" d="M46.1 24.5c0-1.6-.1-3.1-.4-4.5H24v9h12.4c-.5 2.7-2 5-4.3 6.5l7.5 5.8c4.4-4.1 6.5-10.1 6.5-16.8Z"/>
                    <path fill="#FBBC05" d="M10.5 28.6a14.5 14.5 0 0 1 0-9.2l-7.9-6.1a24 24 0 0 0 0 21.4l7.9-6.1Z"/>
                    <path fill="#34A853" d="M24 48c6.2 0 11.4-2 15.2-6.7l-7.5-5.8c-2.1 1.4-4.7 2.2-7.7 2.2-6.3 0-11.6-4.2-13.5-9.9l-7.9 6.1C6.5 41.8 14.6 48 24 48Z"/>
                </svg>
            </button>

            <!-- Apple -->
            <button class="social-btn" type="button"
                    title="Login dengan Apple">
                <svg viewBox="0 0 24 24" fill="#333">
                    <path d="M16.4 12.8c0-2.4 2-3.5 2.1-3.6-1.1-1.7-2.9-1.9-3.5-1.9-1.5-.2-2.9.9-3.7.9-.8 0-2-.9-3.3-.9-1.7 0-3.2 1-4.1 2.5-1.8 3.1-.5 7.7 1.3 10.2.9 1.2 1.9 2.6 3.2 2.5 1.3-.1 1.8-.8 3.3-.8 1.5 0 1.9.8 3.3.8 1.4 0 2.3-1.2 3.2-2.5 1-1.4 1.4-2.8 1.4-2.9-.1 0-3.2-1.2-3.2-4.3ZM14.1 5.8c.7-.8 1.2-1.9 1.1-3-1 .1-2.2.7-2.9 1.5-.6.7-1.2 1.8-1.1 2.9 1.1.1 2.2-.5 2.9-1.4Z"/>
                </svg>
            </button>

            <!-- Microsoft -->
            <button class="social-btn" type="button"
                    title="Login dengan Microsoft">
                <svg viewBox="0 0 24 24">
                    <path fill="#F25022" d="M1 1h10v10H1z"/>
                    <path fill="#7FBA00" d="M13 1h10v10H13z"/>
                    <path fill="#00A4EF" d="M1 13h10v10H1z"/>
                    <path fill="#FFB900" d="M13 13h10v10H13z"/>
                </svg>
            </button>

            <!-- Passkey -->
            <button class="social-btn" type="button"
                    title="Login dengan Passkey">
                <span class="passkey-icon">🔑</span>
            </button>

        </div>

        <div class="footer">
            © 2026 STOCKIFY. All Rights Reserved.
        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.getElementById('toggleButton');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'Sembunyi';
        } else {
            password.type = 'password';
            button.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
```