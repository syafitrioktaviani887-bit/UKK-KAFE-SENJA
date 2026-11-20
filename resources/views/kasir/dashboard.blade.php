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

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            border-left: 5px solid #795548;
        }

        .stat-card p {
            margin: 0 0 12px;
            color: #777;
            font-size: 14px;
        }

        .stat-card h2 {
            margin: 0;
            font-size: 28px;
            color: #3b2922;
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
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f8f5f3;
            color: #3b2922;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            background: #eee;
        }

        .kosong {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        @media(max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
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

            .stats {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media(max-width: 550px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .main {
                overflow-x: auto;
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
        <a href="{{ route('kasir.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('kasir.menu.index') }}">Daftar Menu</a>
        <a href="{{ route('pesanan.index') }}">Pengelolaan Pesanan</a>
        <a href="{{ route('kasir.pelanggan.index') }}">Data Pelanggan</a>
        <a href="{{ route('kasir.pelanggan.reset') }}">Reset Password Pelanggan</a>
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

    <div class="stats">

        <div class="stat-card">
            <p>Total Pesanan Hari Ini</p>
            <h2>{{ $totalPesanan }}</h2>
        </div>

        <div class="stat-card">
            <p>Pesanan Baru</p>
            <h2>{{ $pesananBaru }}</h2>
        </div>

        <div class="stat-card">
            <p>Pesanan Diproses</p>
            <h2>{{ $pesananDiproses }}</h2>
        </div>

        <div class="stat-card">
            <p>Pesanan Selesai</p>
            <h2>{{ $pesananSelesai }}</h2>
        </div>

    </div>

    <div class="section">

        <h2>5 Pesanan Terbaru</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Pelanggan</th>
                    <th>Meja</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pesananTerbaru as $index => $pesanan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $pesanan->nama_pelanggan ?? '-' }}</td>
                        <td>{{ $pesanan->nomor_meja ?? '-' }}</td>
                        <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                        <td>
                            <span class="status">
                                {{ $pesanan->status }}
                            </span>
                        </td>
                        <td>
                            {{ $pesanan->tanggal_pesanan
                                ? \Carbon\Carbon::parse($pesanan->tanggal_pesanan)->format('d-m-Y H:i')
                                : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="kosong">
                            Belum ada pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</main>

</body>
</html>
