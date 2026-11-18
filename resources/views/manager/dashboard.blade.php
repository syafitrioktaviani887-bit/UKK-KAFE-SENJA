<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manager - Kedai Kopi Senja</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f5;
            color: #222;
        }

        /* SIDEBAR */
        .sidebar {
            width: 248px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #3b2922;
            color: white;
            padding: 30px 25px;
            overflow-y: auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 45px;
        }

        .logo-icon {
            font-size: 43px;
            margin-bottom: 12px;
        }

        .logo p {
            margin: 0 0 16px;
            font-size: 15px;
        }

        .logo h2 {
            font-size: 23px;
            margin: 0;
        }

        .sidebar a {
            display: block;
            padding: 14px;
            margin-bottom: 8px;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 15px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #795548;
        }

        /* LOGOUT */
        .logout {
            position: absolute;
            bottom: 25px;
            left: 25px;
            right: 25px;
        }

        .logout button {
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 6px;
            background: #c0392b;
            color: white;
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .header h1 {
            font-size: 30px;
        }

        .profile {
            background: white;
            padding: 10px 18px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        /* KARTU DASHBOARD */
        .cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .card {
            background: white;
            padding: 25px 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card .icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .card h3 {
            font-size: 15px;
            font-weight: normal;
            color: #555;
        }

        .card p {
            font-size: 35px;
            font-weight: bold;
            margin-top: 15px;
            color: #3b2922;
        }

        /* STOK MENIPIS */
        .stock-section {
            background: white;
            padding: 25px;
            border-radius: 11px;
            max-width: 750px;
            margin-left: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .stock-section h2 {
            margin-bottom: 20px;
            font-size: 20px;
            color: #3b2922;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 450px;
            font-size: 13px;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #3b2922;
            color: white;
        }

        tr:nth-child(even) {
            background: #f5f5f5;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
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
                right: 15px;
            }
        }

        @media (max-width: 600px) {
            .cards {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <div class="logo-icon">☕</div>
            <p>Kedai</p>
            <h2>Kopi Senja</h2>
        </div>

        <nav>
            <a href="{{ route('manager.dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('manager.bahan.index') }}">Data Bahan</a>
            <a href="{{ route('manager.menu.index') }}">Data Menu</a>
            <a href="{{ route('manager.resep.index') }}">Data Resep</a>
            <a href="{{ route('manager.stok_masuk.index') }}">Stok Masuk</a>
            <a href="{{ route('pesanan.index') }}">Pengelolaan Pesanan</a>
            <a href="{{ route('manager.laporan.index') }}">Laporan</a>
            <a href="{{ route('manager.bahan.index') }}#import-csv">Import CSV</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="logout">
            @csrf
            <button type="submit">Logout</button>
        </form>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main">

        <div class="header">
            <h1>Dashboard Manager</h1>

            <div class="profile">
                {{ auth()->user()->name }} ▼
            </div>
        </div>

        <!-- KARTU DASHBOARD -->
        <div class="cards">

            <div class="card">
                <div class="icon">🫘</div>
                <h3>Total Bahan</h3>
                <p>{{ $totalBahan }}</p>
            </div>

            <div class="card">
                <div class="icon">☰</div>
                <h3>Total Menu</h3>
                <p>{{ $totalMenu }}</p>
            </div>

            <div class="card">
                <div class="icon">🛒</div>
                <h3>Pesanan Hari Ini</h3>
                <p>{{ $pesananHariIni }}</p>
            </div>

            <div class="card">
                <div class="icon">📉</div>
                <h3>Stok Menipis</h3>
                <p>{{ $jumlahStokMenipis }}</p>
            </div>

        </div>

        <!-- TABEL STOK MENIPIS -->
        <section class="stock-section">

            <h2>Stok Menipis</h2>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Bahan</th>
                            <th>Stok</th>
                            <th>Stok Minimum</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($stokMenipis as $bahan)
                            <tr>
                                <td>{{ $bahan->nama_bahan }}</td>
                                <td>
                                    {{ rtrim(rtrim(number_format((float) $bahan->stok, 2, ',', '.'), '0'), ',') }}
                                    {{ $bahan->satuan_dasar }}
                                </td>
                                <td>
                                    {{ rtrim(rtrim(number_format((float) $bahan->stok_minimum, 2, ',', '.'), '0'), ',') }}
                                    {{ $bahan->satuan_dasar }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center;">
                                    Tidak ada stok menipis
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </section>

    </main>

</body>
</html>
