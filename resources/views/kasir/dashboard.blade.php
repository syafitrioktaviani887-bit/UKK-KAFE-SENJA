
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kasir - Kedai Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f5f5f5;
            color: #333;
        }

        /* SIDEBAR */
        .sidebar {
            width: 248px;
            height: 100vh;
            background: #3b2922;
            padding: 30px 25px;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 45px;
        }

        .logo div {
            font-size: 43px;
            margin-bottom: 12px;
        }

        .logo p {
            margin: 0 0 16px;
            font-size: 15px;
        }

        .logo h2 {
            margin: 0;
            font-size: 23px;
        }

        .menu a {
            display: block;
            padding: 14px;
            margin-bottom: 8px;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 15px;
        }

        .menu a:hover,
        .menu a.active {
            background: #795548;
        }

        .menu .disabled {
            opacity: 0.65;
            cursor: default;
        }

        /* LOGOUT */
        .logout {
            position: absolute;
            bottom: 25px;
            left: 25px;
            width: 198px;
        }

        .logout button {
            width: 100%;
            padding: 11px;
            background: #c0392b;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .logout button:hover {
            background: #842029;
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: 248px;
            padding: 30px 34px;
            min-width: 0;
        }

        .header {
            margin-bottom: 35px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 30px;
        }

        .header p {
            margin: 0;
            color: #777;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 11px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .card h2 {
            margin-top: 0;
            font-size: 20px;
        }

        .card p {
            color: #777;
            line-height: 1.6;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
                padding: 20px 15px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
            }

            .logout {
                left: 15px;
                width: 160px;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">
        <div>☕</div>
        <p>Kedai</p>
        <h2>Kopi Senja</h2>
    </div>

    <nav class="menu">
        <a href="{{ route('kasir.dashboard') }}" class="active"> Dashboard</a>
        <a href="#" class="disabled"> Daftar Menu</a>
        <a href="{{ route('pesanan.index') }}"> Pengelolaan Pesanan</a>
        <a href="#" class="disabled"> Data Pelanggan</a>
        <a href="#" class="disabled">Reset Password Pelanggan</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</aside>

<main class="main">

    <div class="header">
        <h1>Dashboard Kasir</h1>
        <p>Selamat datang di Kedai Kopi Senja.</p>
    </div>

    <div class="card">
        <h2>Selamat Datang, Kasir!</h2>
        <p>
            Selamat bekerja di Kedai Kopi Senja.
            Silakan gunakan menu di sebelah kiri untuk
            mengakses pengelolaan pesanan dan fitur Kasir lainnya.
        </p>
    </div>

</main>

</body>
</html>
