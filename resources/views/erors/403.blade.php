<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak | Stockify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #FAF5EF;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: #5F493D;
        }

        .container {
            text-align: center;
            background: white;
            padding: 45px 35px;
            border: 1px solid #EDE2D8;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(118, 87, 70, 0.10);
            max-width: 450px;
            width: 100%;
        }

        .flower {
            font-size: 55px;
            margin-bottom: 18px;
        }

        h1 {
            color: #765746;
            font-size: 27px;
            margin-bottom: 12px;
        }

        p {
            color: #8B776A;
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 25px;
        }

        a {
            display: inline-block;
            background: #8B6B56;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            transition: 0.2s;
        }

        a:hover {
            background: #765746;
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="flower">🌸</div>

        <h1>Akses Ditolak!</h1>

        <p>
            Maaf, kamu tidak memiliki hak akses
            untuk membuka halaman ini.
            Silakan kembali ke halaman utama Stockify.
        </p>

        <a href="{{ route('dashboard') }}">
            ← Kembali ke Stockify
        </a>

    </div>
</body>
</html>
