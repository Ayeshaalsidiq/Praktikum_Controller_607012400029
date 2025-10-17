<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f2f5;
            text-align: center;
        }

        .welcome-box {
            padding: 40px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
        }

        span {
            font-weight: bold;
            color: #1877f2;
        }
    </style>
</head>

<body>
    <div class="welcome-box">
        <h1>Selamat Datang di Dashboard, <span>{{ session('username') }}</span>! 👋</h1>
        <p>Kamu berhasil login.</p>
    </div>
</body>

</html>