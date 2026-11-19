<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kedai Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #fff;
            color: #222;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .welcome-container {
            width: 100%;
            max-width: 560px;
            text-align: center;
        }

        .brand-mark {
            width: 66px;
            height: 66px;
            margin: 0 auto 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #171717;
            color: #fff;
            border-radius: 14px;
            font-size: 25px;
            font-weight: 700;
        }

        h1 {
            margin: 0;
            font-size: 32px;
            letter-spacing: -1px;
        }

        .subtitle {
            margin: 12px 0 30px;
            color: #777;
            font-size: 14px;
            line-height: 1.7;
        }

        .welcome-card {
            padding: 30px;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            background: #fff;
        }

        .welcome-card h2 {
            margin: 0 0 10px;
            font-size: 19px;
        }

        .welcome-card p {
            margin: 0 0 24px;
            color: #777;
            font-size: 13px;
            line-height: 1.6;
        }

        .login-button {
            display: inline-block;
            padding: 12px 28px;
            border: 1px solid #171717;
            border-radius: 6px;
            background: #171717;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .login-button:hover {
            background: #333;
        }

        .footer {
            margin-top: 26px;
            color: #999;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            h1 {
                font-size: 27px;
            }

            .welcome-card {
                padding: 24px 18px;
            }
        }
    </style>
</head>

<body>
    <main class="welcome-container">
        <div class="brand-mark">KS</div>

        <h1>Kedai Kopi Senja</h1>

        <p class="subtitle">
            Sistem Manajemen Kafe
            <br>
            Kelola operasional kafe dengan lebih terstruktur.
        </p>

        <section class="welcome-card">
            <h2>Selamat Datang</h2>

            <p>
                Silakan masuk ke sistem untuk mengakses
                pengelolaan bahan baku, menu, resep, stok,
                dan transaksi pesanan.
            </p>

            <a href="{{ url('/login') }}" class="login-button">
                Masuk ke Sistem
            </a>
        </section>

        <div class="footer">
            &copy; 2026 Kedai Kopi Senja
        </div>
    </main>
</body>
</html>
