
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
            background: #fff5f8;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #765464;
        }

        .container {
            text-align: center;
            background: white;
            padding: 45px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(189, 102, 136, 0.12);
            max-width: 450px;
            width: 90%;
        }

        .flower {
            font-size: 55px;
            margin-bottom: 15px;
        }

        h1 {
            color: #BD6688;
            font-size: 28px;
            margin-bottom: 12px;
        }

        p {
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        a {
            display: inline-block;
            background: #BD6688;
            color: white;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: bold;
        }

        a:hover {
            background: #a95778;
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
