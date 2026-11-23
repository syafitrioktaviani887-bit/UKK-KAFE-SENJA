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

        .main {
            margin-left: 248px;
            padding: 30px 34px;
            min-width: 0;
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

        .card {
            background: white;
            padding: 28px;
            border-radius: 11px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-bottom: 25px;
        }

        .card h2 {
            margin-top: 0;
            margin-bottom: 22px;
            font-size: 21px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            background: white;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #795548;
        }

        .form-group select option:disabled {
            color: #c0392b;
            background: #f8d7da;
        }

        .menu-item {
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 12px;
            align-items: end;
            margin-bottom: 13px;
        }

        .menu-item .form-group {
            margin-bottom: 0;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 10px 14px;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 13px;
            margin: 2px;
            text-decoration: none;
            text-align: center;
        }

        .btn-tambah {
            background: #795548;
            margin-top: 15px;
        }

        .btn-hapus {
            background: #c0392b;
            margin-bottom: 0;
        }

        .btn-simpan {
            background: #218838;
            padding: 12px 20px;
            margin-top: 20px;
            font-size: 14px;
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

        .btn-struk {
            background: #795548;
        }

        .btn:hover {
            opacity: 0.85;
        }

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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1100px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            .menu-item {
                grid-template-columns: 1fr 1fr auto;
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

        @if(auth()->user()->role === 'manager')

            <a href="{{ route('manager.dashboard') }}"
                class="{{ request()->routeIs('manager.dashboard') ? 'active' : '' }}">Dashboard</a>

            <a href="{{ route('manager.bahan.index') }}"
                class="{{ request()->routeIs('manager.bahan.*') ? 'active' : '' }}">Data Bahan</a>

            <a href="{{ route('manager.menu.index') }}"
                class="{{ request()->routeIs('manager.menu.*') ? 'active' : '' }}">Data Menu</a>

            <a href="{{ route('manager.resep.index') }}"
                class="{{ request()->routeIs('manager.resep.*') ? 'active' : '' }}">Data Resep</a>

            <a href="{{ route('manager.stok_masuk.index') }}"
                class="{{ request()->routeIs('manager.stok_masuk.*') ? 'active' : '' }}">Stok Masuk</a>

            <a href="{{ route('pesanan.index') }}" class="active">Pengelolaan Pesanan</a>

            <a href="{{ route('manager.laporan.index') }}"
                class="{{ request()->routeIs('manager.laporan.*') ? 'active' : '' }}">Laporan</a>

            <a href="{{ route('manager.bahan.index') }}#import-csv">Import CSV</a>

        @elseif(auth()->user()->role === 'kasir')

            <a href="{{ route('kasir.dashboard') }}">Dashboard</a>
            <a href="{{ route('kasir.menu.index') }}">Daftar Menu</a>
            <a href="{{ route('pesanan.index') }}" class="active">Pengelolaan Pesanan</a>
            <a href="{{ route('kasir.pelanggan.index') }}">Data Pelanggan</a>
            <a href="{{ route('kasir.pelanggan.reset') }}">Reset Password Pelanggan</a>

        @endif

    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</aside>

<main class="main">

    <div class="header">
        <h1>Pengelolaan Pesanan</h1>
        <p>Kelola dan pantau pesanan Kedai Kopi Senja.</p>
    </div>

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


    {{-- FORM BUAT PESANAN KHUSUS KASIR --}}
    @if(auth()->user()->role === 'kasir')

        <div class="card">

            <h2>Buat Pesanan Baru</h2>

            <form action="{{ route('pesanan.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Pelanggan</label>
                        <input
                            type="text"
                            name="nama_pelanggan"
                            placeholder="Masukkan nama pelanggan (opsional)"
                            value="{{ old('nama_pelanggan') }}">
                    </div>

                    <div class="form-group">
                        <label>Nomor Meja</label>
                        <select name="nomor_meja" required>
                            <option value="">Pilih Nomor Meja</option>

                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}"
                                    {{ old('nomor_meja') == $i ? 'selected' : '' }}>
                                    Meja {{ $i }}
                                </option>
                            @endfor

                        </select>
                    </div>

                </div>

                <h3>Daftar Menu Pesanan</h3>

                <div id="daftar-menu">

                    <div class="menu-item">

                        <div class="form-group">
                            <label>Pilih Menu</label>

                            <select name="menu[0][id_menu]" required>
                                <option value="">Pilih Menu</option>

                                @foreach($menus as $menu)
                                    <option
                                        value="{{ $menu->id_menu }}"
                                        {{ !$menu->stok_tersedia ? 'disabled' : '' }}>

                                        {{ $menu->nama_menu }}
                                        - Rp {{ number_format($menu->harga, 0, ',', '.') }}

                                        {{ $menu->stok_tersedia ? '(Tersedia)' : '(Habis)' }}

                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah</label>
                            <input
                                type="number"
                                name="menu[0][jumlah]"
                                min="1"
                                value="1"
                                required>
                        </div>

                        <button
                            type="button"
                            class="btn btn-hapus"
                            onclick="hapusMenu(this)"
                            style="visibility:hidden">
                            Hapus
                        </button>

                    </div>

                </div>

                <button type="button" class="btn btn-tambah" onclick="tambahMenu()">
                    + Tambah Menu
                </button>

                <div class="form-group" style="margin-top:25px; max-width:400px;">
                    <label>Metode Pembayaran</label>

                    <select name="metode_pembayaran" required>
                        <option value="">Pilih Pembayaran</option>
                        <option value="Tunai">Tunai</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-simpan">
                    Buat Pesanan
                </button>

            </form>

        </div>

    @endif


    {{-- TABEL DAFTAR PESANAN --}}
    <div class="card">

        <h2>Daftar Pesanan</h2>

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

                            <td>
                                {{ $pesanan->nomor_meja }}
                            </td>

                            <td>
                                @foreach($pesanan->detailPesanans as $detail)
                                    {{ $detail->nama_menu }}
                                    ({{ $detail->jumlah }}x)
                                    <br>
                                @endforeach
                            </td>

                            <td>
                                {{ $pesanan->metode_pembayaran }}
                            </td>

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

                                    {{-- TOMBOL LIHAT STRUK --}}
                                    <a
                                        href="{{ route('pesanan.struk', $pesanan->id_pesanan) }}"
                                        class="btn btn-struk"
                                        target="_blank">
                                        Lihat Struk
                                    </a>

                                    {{-- AKSI KHUSUS KASIR --}}
                                    @if(auth()->user()->role === 'kasir')

                                        @if($pesanan->status == 'Baru')

                                            <form
                                                action="{{ route('pesanan.status', $pesanan->id_pesanan) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')

                                                <input
                                                    type="hidden"
                                                    name="status"
                                                    value="Diproses">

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

                                                <input
                                                    type="hidden"
                                                    name="status"
                                                    value="Selesai">

                                                <button class="btn btn-selesai" type="submit">
                                                    Selesaikan
                                                </button>

                                            </form>

                                        @endif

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


<script>
    let nomorMenu = 1;

    function tambahMenu() {

        const daftarMenu = document.getElementById('daftar-menu');

        const menuBaru = document.createElement('div');

        menuBaru.className = 'menu-item';

        menuBaru.innerHTML = `
            <div class="form-group">
                <label>Pilih Menu</label>

                <select name="menu[${nomorMenu}][id_menu]" required>
                    <option value="">Pilih Menu</option>

                    @foreach($menus as $menu)
                        <option
                            value="{{ $menu->id_menu }}"
                            {{ !$menu->stok_tersedia ? 'disabled' : '' }}>

                            {{ $menu->nama_menu }}
                            - Rp {{ number_format($menu->harga, 0, ',', '.') }}

                            {{ $menu->stok_tersedia ? '(Tersedia)' : '(Habis)' }}

                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label>Jumlah</label>

                <input
                    type="number"
                    name="menu[${nomorMenu}][jumlah]"
                    min="1"
                    value="1"
                    required>
            </div>

            <button
                type="button"
                class="btn btn-hapus"
                onclick="hapusMenu(this)">
                Hapus
            </button>
        `;

        daftarMenu.appendChild(menuBaru);

        nomorMenu++;
    }


    function hapusMenu(button) {

        const daftarMenu = document.getElementById('daftar-menu');

        if (daftarMenu.children.length > 1) {
            button.closest('.menu-item').remove();
        }

    }
</script>

</body>
</html>
