
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stockify - Home</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #fff7fa;
            color: #513b46;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 8%;
            background: white;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #bd718f;
        }

        nav a {
            text-decoration: none;
            color: #694b5a;
            margin-left: 25px;
        }

        .btn {
            background: #c77d9b;
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
        }

        .hero {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 60px 10%;
            gap: 40px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            color: #a95779;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 30px;
            max-width: 500px;
        }

        .illustration {
            background: #f4dce6;
            padding: 60px;
            border-radius: 50%;
            font-size: 110px;
        }

        footer {
            text-align: center;
            padding: 25px;
            background: white;
            color: #9b7184;
        }

        @media(max-width: 700px) {
            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero h1 {
                font-size: 36px;
            }

            .illustration {
                font-size: 75px;
            }
        }
    </style>
</head>

<body>

    <nav>
        <div class="logo">Stockify.</div>

        <div>
            <a href="/">Home</a>
            <a href="/login" class="btn">Login</a>
        </div>
    </nav>

    <section class="hero">
        <div>
            <h1>Manage Your Stock Easily</h1>

            <p>
                Selamat datang di Stockify!
                Sistem manajemen persediaan barang
                yang membantu kamu mengelola stok,
                barang masuk, dan barang keluar
                dengan lebih mudah dan efisien.
            </p>

            <a href="/login" class="btn">Mulai Sekarang →</a>
        </div>

        <div class="illustration">📦</div>
    </section>

    <footer>
        © 2026 Stockify. All Rights Reserved.
    </footer>

</body>
</html>
