<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kedai Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #222;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand-mark {
            width: 52px;
            height: 52px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #171717;
            color: white;
            border-radius: 12px;
            font-size: 22px;
            font-weight: bold;
        }

        .brand h1 {
            margin: 0;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .brand p {
            margin: 7px 0 0;
            color: #777;
            font-size: 13px;
        }

        .login-card {
            background: #fff;
            padding: 32px;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
        }

        .login-card h2 {
            margin: 0 0 8px;
            font-size: 21px;
            font-weight: 600;
        }

        .subtitle {
            margin: 0 0 26px;
            color: #777;
            font-size: 13px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #dcdcdc;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            background: white;
            color: #222;
        }

        input:focus {
            border-color: #222;
        }

        input::placeholder {
            color: #aaa;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            border: 1px solid #171717;
            border-radius: 6px;
            background: #171717;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #333;
        }

        .error-box {
            background: #fff;
            color: #b42318;
            padding: 12px;
            border: 1px solid #f0caca;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error-box p {
            margin: 4px 0;
        }

        .footer {
            margin-top: 22px;
            text-align: center;
            color: #999;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="brand">
            <div class="brand-mark">KS</div>
            <h1>Kedai Kopi Senja</h1>
            <p>Sistem Manajemen Kafe</p>
        </div>

        <div class="login-card">
            <h2>Selamat Datang</h2>

            <p class="subtitle">
                Silakan masuk menggunakan akun Anda.
            </p>

            @if ($errors->any())
                <div class="error-box">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        autocomplete="username"
                        required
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

                <button type="submit" class="login-button">
                    Masuk
                </button>
            </form>
        </div>

        <div class="footer">
            &copy; 2026 Kedai Kopi Senja
        </div>
    </div>
</body>
</html>
