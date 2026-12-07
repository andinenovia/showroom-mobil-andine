<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Andine Showroom</title>

    <style>
        * { box-sizing: border-box; }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #fff4f9, #fce0ed);
            color: #333333;
            font-family: Arial, Helvetica, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 460px;
            padding: 40px;
            background: #ffffff;
            border: 1px solid #f8d1e2;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(168, 23, 80, .12);
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            color: #ffffff;
            background: linear-gradient(135deg, #e91e78, #a81750);
            border-radius: 16px;
            font-size: 29px;
            font-weight: 700;
        }

        h1 {
            margin: 0 0 10px;
            color: #a81750;
            font-size: 25px;
            text-align: center;
        }

        .subtitle {
            margin: 0 0 28px;
            color: #777777;
            font-size: 14px;
            text-align: center;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px;
            color: #9b2222;
            background: #fff0f0;
            border: 1px solid #f3cccc;
            border-radius: 8px;
            font-size: 14px;
        }

        .form-group { margin-bottom: 19px; }

        label {
            display: block;
            margin-bottom: 8px;
            color: #553044;
            font-weight: 700;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #e7c4d4;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #e91e78;
            box-shadow: 0 0 0 3px rgba(233, 30, 120, .12);
        }

        .btn-login {
            width: 100%;
            margin-top: 5px;
            padding: 14px;
            color: #ffffff;
            background: linear-gradient(110deg, #a81750, #e91e78);
            border: 0;
            border-radius: 9px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 700;
            transition: opacity .2s, transform .2s;
        }

        .btn-login:hover { opacity: .93; transform: translateY(-1px); }

        .back-link {
            display: block;
            margin-top: 23px;
            color: #e91e78;
            text-align: center;
            text-decoration: none;
        }

        .back-link:hover { color: #a81750; text-decoration: underline; }

        .footer {
            margin-top: 30px;
            color: #999999;
            font-size: 12px;
            text-align: center;
        }

        @media (max-width: 480px) {
            .login-card { padding: 30px 23px; }
            h1 { font-size: 22px; }
        }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="logo">A</div>
        <h1>Login Administrator</h1>
        <p class="subtitle">Selamat datang di Andine Showroom Mobil</p>

        @if (session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.process') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email administrator"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button class="btn-login" type="submit">Login</button>
        </form>

        <a class="back-link" href="{{ route('home') }}">&larr; Kembali ke Website</a>

        <p class="footer">&copy; {{ date('Y') }} Andine Showroom. All Rights Reserved.</p>
    </main>
</body>
</html>
