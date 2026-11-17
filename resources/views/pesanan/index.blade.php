<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Pesanan - Kedai Kopi Senja</title>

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

        /* NOTIFIKASI */
        .alert {
            padding: 13px;
            border-radius: 6px;
            margin-bottom: 18px;
            background: #e8f5e9;
            color: #218838;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        /* TABEL */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
            font-size: 13px;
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
            vertical-align: middle;
        }

        tr:hover {
            background: #fafafa;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .baru {
            background: #fff3cd;
            color: #856404;
        }

        .diproses {
            background: #cce5ff;
            color: #004085;
        }

        .selesai {
            background: #d4edda;
            color: #155724;
        }

        .dibatalkan {
            background: #f8d7da;
            color: #721c24;
        }

        /* TOMBOL AKSI */
        .btn {
            border: none;
            padding: 8px 11px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 12px;
            margin: 2px;
        }

        .btn-proses {
            background: #2980b9;
        }

        .btn-selesai {
            background: #218838;
        }

        .btn-batal {
            background: #c0392b;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .aksi form {
            margin-bottom: 4px;
        }

        .empty {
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
            }

            .logout {
                left: 15px;
                width: 160px;
            }
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">

    <div class="logo">
        <div>☕</div>
        <p>Kedai</p>
        <h2>Kopi Senja</h2>
    </div>

    <nav class="menu">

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
        <h1>Pengelolaan Pesanan</h1>
        <p>Kelola dan pantau pesanan Kedai Kopi Senja.</p>
    </div>

    <div class="card">

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Meja</th>
                        <th>Detail Pesanan</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pesanans as $pesanan)
                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ date('d/m/Y H:i', strtotime($pesanan->tanggal_pesanan)) }}
                            </td>

                            <td>
                                {{ $pesanan->nama_pelanggan ?? 'Pelanggan' }}
                            </td>

                            <td>{{ $pesanan->nomor_meja }}</td>

                            <td>
                                @foreach($pesanan->detailPesanans as $detail)
                                    {{ $detail->nama_menu }}
                                    ({{ $detail->jumlah }}x)
                                    <br>
                                @endforeach
                            </td>

                            <td>{{ $pesanan->metode_pembayaran }}</td>

                            <td>
                                Rp {{ number_format($pesanan->total, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="status
                                    @if($pesanan->status == 'Baru') baru
                                    @elseif($pesanan->status == 'Diproses') diproses
                                    @elseif($pesanan->status == 'Selesai') selesai
                                    @else dibatalkan
                                    @endif">
                                    {{ $pesanan->status }}
                                </span>
                            </td>

                            <td>
                                <div class="aksi">

                                    @if($pesanan->status == 'Baru')

                                        <form
                                            action="{{ route('pesanan.status', $pesanan->id_pesanan) }}"
                                            method="POST">

                                            @csrf
                                            @method('PUT')

                                            <input type="hidden" name="status" value="Diproses">

                                            <button class="btn btn-proses" type="submit">
                                                Proses
                                            </button>
                                        </form>

                                        <form
                                            action="{{ route('pesanan.batal', $pesanan->id_pesanan) }}"
                                            method="POST"
                                            onsubmit="return confirm('Batalkan pesanan ini?')">

                                            @csrf
                                            @method('PUT')

                                            <button class="btn btn-batal" type="submit">
                                                Batalkan
                                            </button>
                                        </form>

                                    @elseif($pesanan->status == 'Diproses')

                                        <form
                                            action="{{ route('pesanan.status', $pesanan->id_pesanan) }}"
                                            method="POST">

                                            @csrf
                                            @method('PUT')

                                            <input type="hidden" name="status" value="Selesai">

                                            <button class="btn btn-selesai" type="submit">
                                                Selesaikan
                                            </button>
                                        </form>

                                    @else
                                        <span>-</span>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="empty">
                                Belum ada pesanan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

</main>

</body>
</html>
