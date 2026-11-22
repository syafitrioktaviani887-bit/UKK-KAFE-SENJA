<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Kedai Kopi Senja</title>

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

        .sidebar {
            width: 248px;
            height: 100vh;
            background: #3b2922;
            padding: 30px 25px;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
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

        .main {
            margin-left: 248px;
            padding: 30px 34px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 30px;
        }

        .header p {
            margin: 0;
            color: #777;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .section h2 {
            margin: 0 0 20px;
            font-size: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f8f5f3;
            color: #3b2922;
        }

        .kosong {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 190px;
                padding: 20px 15px;
            }

            .main {
                margin-left: 190px;
                padding: 20px;
                overflow-x: auto;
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
        <a href="{{ route('kasir.dashboard') }}">Dashboard</a>
        <a href="{{ route('kasir.menu.index') }}">Daftar Menu</a>
        <a href="{{ route('pesanan.index') }}">Pengelolaan Pesanan</a>
        <a href="{{ route('kasir.pelanggan.index') }}" class="active">Data Pelanggan</a>
        <a href="{{ route('kasir.pelanggan.reset') }}">Reset Password Pelanggan</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</aside>

<main class="main">

    <div class="header">
        <h1>Data Pelanggan</h1>
        <p>Daftar pelanggan yang telah mendaftar melalui aplikasi Kedai Kopi Senja.</p>
    </div>

    <div class="section">

        <h2>Daftar Pelanggan</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Nomor HP</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pelanggans as $index => $pelanggan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $pelanggan->nama_pelanggan }}</td>
                        <td>{{ $pelanggan->no_hp }}</td>
                        <td>
                            {{ $pelanggan->created_at
                                ? $pelanggan->created_at->format('d-m-Y')
                                : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="kosong">
                            Belum ada pelanggan yang mendaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</main>

</body>
</html>
