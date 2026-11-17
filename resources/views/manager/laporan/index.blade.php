<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Kedai Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            color: #333;
        }

        /* SIDEBAR */
        .sidebar {
            width: 248px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #3b2922;
            padding: 30px 25px;
            color: white;
            overflow-y: auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 45px;
        }

        .logo .icon {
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

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 14px;
            margin-bottom: 8px;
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
            width: 198px;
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
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .card h2 {
            margin: 0 0 20px;
            font-size: 20px;
            color: #3b2922;
        }

        /* FILTER */
        .filter {
            display: flex;
            align-items: end;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filter label {
            display: block;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .filter input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .btn {
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            background: #795548;
            color: white;
            cursor: pointer;
        }

        .btn:hover {
            background: #3b2922;
        }

        /* TABEL */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 650px;
        }

        th {
            background: #3b2922;
            color: white;
            padding: 13px;
            text-align: left;
        }

        td {
            padding: 13px;
            border-bottom: 1px solid #eee;
        }

        /* RINGKASAN */
        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .summary-item {
            background: #f8f5f3;
            padding: 18px;
            border-radius: 8px;
        }

        .summary-item p {
            margin: 0 0 8px;
            color: #777;
            font-size: 13px;
        }

        .summary-item h3 {
            margin: 0;
            color: #3b2922;
            font-size: 22px;
        }

        .status-aman {
            color: #218838;
            font-weight: bold;
        }

        .status-menipis {
            color: #c0392b;
            font-weight: bold;
        }

        .kosong {
            text-align: center;
            color: #888;
            padding: 20px;
        }

        @media (max-width: 850px) {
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

            .summary {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="logo">
        <div class="icon">☕</div>
        <p>Kedai</p>
        <h2>Kopi Senja</h2>
    </div>

    <nav>
        <a href="{{ route('manager.dashboard') }}"
            class="{{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('manager.bahan.index') }}"
            class="{{ request()->routeIs('manager.bahan.*') ? 'active' : '' }}">
            Data Bahan
        </a>

        <a href="{{ route('manager.menu.index') }}"
            class="{{ request()->routeIs('manager.menu.*') ? 'active' : '' }}">
            Data Menu
        </a>

        <a href="{{ route('manager.resep.index') }}"
            class="{{ request()->routeIs('manager.resep.*') ? 'active' : '' }}">
            Data Resep
        </a>

        <a href="{{ route('manager.stok_masuk.index') }}"
            class="{{ request()->routeIs('manager.stok_masuk.*') ? 'active' : '' }}">
            Stok Masuk
        </a>

        <a href="{{ route('pesanan.index') }}"
            class="{{ request()->routeIs('pesanan.*') ? 'active' : '' }}">
            Pengelolaan Pesanan
        </a>

        <a href="{{ route('manager.laporan.index') }}"
            class="{{ request()->routeIs('manager.laporan.*') ? 'active' : '' }}">
            Laporan
        </a>

        <a href="{{ route('manager.bahan.index') }}#import-csv">
            Import CSV
        </a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</aside>

<!-- KONTEN UTAMA -->
<main class="main">

    <div class="header">
        <h1>Laporan</h1>
        <p>Rekap penjualan, stok bahan, dan keuntungan Kedai Kopi Senja.</p>
    </div>

    <!-- LAPORAN PENJUALAN -->
    <div class="card">
        <h2>1. Laporan Penjualan</h2>

        <form action="{{ route('manager.laporan.index') }}" method="GET" class="filter">
            <div>
                <label>Tanggal Awal</label>
                <input type="date" name="tanggal_awal"
                    value="{{ $tanggalAwal }}">
            </div>

            <div>
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir"
                    value="{{ $tanggalAkhir }}">
            </div>

            <button type="submit" class="btn">Tampilkan</button>
        </form>

        <div class="summary">

            <div class="summary-item">
                <p>Total Pesanan Selesai</p>
                <h3>{{ $totalPesanan }}</h3>
            </div>

            <div class="summary-item">
                <p>Total Pendapatan</p>
                <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
            </div>

            <div class="summary-item">
                <p>Periode Laporan</p>
                <h3 style="font-size:15px;">
                    {{ date('d/m/Y', strtotime($tanggalAwal)) }}
                    -
                    {{ date('d/m/Y', strtotime($tanggalAkhir)) }}
                </h3>
            </div>

        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jumlah Pesanan</th>
                        <th>Pendapatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($penjualanHarian as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ date('d/m/Y', strtotime($item['tanggal'])) }}</td>
                            <td>{{ $item['jumlah_pesanan'] }}</td>
                            <td>Rp {{ number_format($item['pendapatan'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="kosong">
                                Belum ada data penjualan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- LAPORAN STOK -->
    <div class="card">
        <h2>2. Laporan Stok Bahan</h2>

        <div class="summary">

            <div class="summary-item">
                <p>Total Jenis Bahan</p>
                <h3>{{ $totalBahan }}</h3>
            </div>

            <div class="summary-item">
                <p>Bahan Stok Menipis</p>
                <h3>{{ $stokMenipis }}</h3>
            </div>

            <div class="summary-item">
                <p>Bahan dengan Stok Aman</p>
                <h3>{{ $totalBahan - $stokMenipis }}</h3>
            </div>

        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Bahan</th>
                        <th>Stok Saat Ini</th>
                        <th>Stok Minimum</th>
                        <th>Satuan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bahans as $bahan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $bahan->nama_bahan }}</td>

                            <td>
                                {{ rtrim(rtrim(number_format($bahan->stok, 2, '.', ''), '0'), '.') }}
                            </td>

                            <td>
                                {{ rtrim(rtrim(number_format($bahan->stok_minimum, 2, '.', ''), '0'), '.') }}
                            </td>

                            <td>{{ $bahan->satuan_dasar }}</td>

                            <td>
                                @if($bahan->stok <= 0)
                                    <span class="status-menipis">Habis</span>
                                @elseif($bahan->stok <= $bahan->stok_minimum)
                                    <span class="status-menipis">Menipis</span>
                                @else
                                    <span class="status-aman">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kosong">
                                Belum ada data bahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- LAPORAN HPP DAN MARGIN -->
    <div class="card">
        <h2>3. Laporan HPP dan Margin</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>HPP per Porsi</th>
                        <th>Harga Jual</th>
                        <th>Keuntungan</th>
                        <th>Margin</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($laporanHpp as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['nama_menu'] }}</td>
                            <td>Rp {{ number_format($item['hpp'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item['harga_jual'], 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item['keuntungan'], 0, ',', '.') }}</td>
                            <td>{{ number_format($item['margin'], 2, ',', '.') }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="kosong">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p style="font-size:12px; color:#888; margin-top:15px;">
            Catatan: HPP dihitung berdasarkan jumlah bahan per porsi dikalikan
            harga bahan terakhir yang tersimpan.
        </p>
    </div>

</main>

</body>
</html>
