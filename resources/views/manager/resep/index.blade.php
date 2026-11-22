<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Resep - Kedai Kopi Senja</title>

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
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 35px;
        }

        .header h1 {
            font-size: 30px;
            margin: 0;
        }

        .manager {
            font-size: 15px;
        }

        /* CARD */
        .card {
            background: white;
            padding: 28px;
            border-radius: 11px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .card h2 {
            font-size: 23px;
            margin: 0 0 20px;
        }

        /* FORM */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            background: white;
        }

        button {
            padding: 11px 16px;
            border: none;
            border-radius: 5px;
            background: #3b2922;
            color: white;
            cursor: pointer;
        }

        button:hover {
            opacity: 0.85;
        }

        hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 24px 0;
        }

        /* TABEL */
        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th {
            background: #3b2922;
            color: white;
            padding: 13px;
            text-align: left;
            font-size: 14px;
        }

        td {
            padding: 12px;
            border: 1px solid #ddd;
            vertical-align: middle;
            font-size: 14px;
        }

        tr:hover {
            background: #fafafa;
        }

        td input {
            margin-bottom: 8px;
        }

        /* TOMBOL */
        .btn-edit {
            background: #d9a441;
        }

        .btn-delete {
            background: #c0392b;
        }

        /* NOTIFIKASI */
        .alert {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 5px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 20px 15px;
            }

            .logout {
                position: static;
                width: 100%;
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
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

    <nav class="menu">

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

        <a href="{{ route('pesanan.index') }}"
            class="{{ request()->routeIs('pesanan.*') ? 'active' : '' }}">Pengelolaan Pesanan</a>

        <a href="{{ route('manager.laporan.index') }}"
            class="{{ request()->routeIs('manager.laporan.*') ? 'active' : '' }}">Laporan</a>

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
        <h1>Data Resep</h1>

        <div class="manager">
            Manager: {{ auth()->user()->name }}
        </div>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM IMPORT CSV RESEP -->
    <div class="card" id="import-csv">

        <h2>Import CSV Resep</h2>

        <p style="font-size:14px; color:#666; line-height:1.6;">
            Unggah file resep.csv sesuai format soal UKK.
            Kolom CSV: kode_menu, nama_bahan, takaran, satuan.
        </p>

        <form action="{{ route('manager.resep.import') }}"
            method="POST"
            enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Pilih File CSV Resep</label>

                <input
                    type="file"
                    name="file_csv"
                    accept=".csv,.txt"
                    required
                >
            </div>

            <button type="submit"
                    onclick="return confirm('Yakin ingin mengimpor data resep dari CSV?')">
                Import Resep
            </button>

        </form>

        <p style="font-size:13px; color:#777; margin-top:15px;">
            Catatan: Resep yang sudah ada tidak akan ditambahkan ulang.
            Bahan yang tidak terdaftar atau satuannya tidak sesuai akan dilewati.
        </p>

    </div>

    <!-- FORM TAMBAH RESEP -->
    <div class="card">

        <h2>Tambah Resep</h2>

        <form action="{{ route('manager.resep.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div>

                    <div class="form-group">
                        <label>Pilih Menu</label>

                        <select name="id_menu" required>
                            <option value="">-- Pilih Menu --</option>

                            @foreach($menus as $menu)
                                <option value="{{ $menu->id_menu }}"
                                    {{ old('id_menu') == $menu->id_menu ? 'selected' : '' }}>
                                    {{ $menu->nama_menu }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Pilih Bahan</label>

                        <select name="id_bahan" required>
                            <option value="">-- Pilih Bahan --</option>

                            @foreach($bahans as $bahan)
                                <option value="{{ $bahan->id_bahan }}"
                                    {{ old('id_bahan') == $bahan->id_bahan ? 'selected' : '' }}>
                                    {{ $bahan->nama_bahan }}
                                    ({{ $bahan->satuan_dasar }})
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                <div>

                    <div class="form-group">
                        <label>Jumlah Bahan per Porsi</label>

                        <input
                            type="number"
                            name="jumlah_per_porsi"
                            step="0.01"
                            min="0.01"
                            value="{{ old('jumlah_per_porsi') }}"
                            placeholder="Contoh: 15"
                            required
                        >
                    </div>

                </div>

            </div>

            <button type="submit">+ Tambah Resep</button>

        </form>

        <hr>

        <!-- DAFTAR RESEP BERDASARKAN MENU -->
        <h2>Daftar Resep</h2>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Daftar Bahan dan Takaran</th>
                    </tr>
                </thead>

                <tbody>

                    @php
                        $kelompokResep = $reseps->groupBy('id_menu');
                    @endphp

                    @forelse($kelompokResep as $idMenu => $daftarResep)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>
                                    {{ $daftarResep->first()->menu->nama_menu ?? '-' }}
                                </strong>
                            </td>

                            <td>

                                @foreach($daftarResep as $resep)

                                    <div style="
                                        padding: 12px;
                                        margin-bottom: 8px;
                                        background: #f8f5f2;
                                        border-radius: 6px;
                                    ">

                                        <strong>
                                            {{ $resep->bahan->nama_bahan ?? '-' }}
                                        </strong>

                                        — {{ $resep->jumlah_per_porsi }}
                                        {{ $resep->bahan->satuan_dasar ?? '' }}

                                        <div style="
                                            display: flex;
                                            gap: 8px;
                                            flex-wrap: wrap;
                                            margin-top: 10px;
                                        ">

                                            <form
                                                action="{{ route('manager.resep.update', $resep->id_resep) }}"
                                                method="POST"
                                                style="display:flex; gap:6px; align-items:center;">

                                                @csrf
                                                @method('PUT')

                                                <input
                                                    type="hidden"
                                                    name="id_menu"
                                                    value="{{ $resep->id_menu }}"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_bahan"
                                                    value="{{ $resep->id_bahan }}"
                                                >

                                                <input
                                                    type="number"
                                                    name="jumlah_per_porsi"
                                                    value="{{ $resep->jumlah_per_porsi }}"
                                                    min="0.01"
                                                    step="0.01"
                                                    style="width:100px; margin:0;"
                                                    required
                                                >

                                                <button type="submit" class="btn-edit">
                                                    Simpan
                                                </button>

                                            </form>

                                            <form
                                                action="{{ route('manager.resep.destroy', $resep->id_resep) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus bahan ini dari resep?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn-delete">
                                                    Hapus
                                                </button>

                                            </form>

                                        </div>

                                    </div>

                                @endforeach

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" style="text-align:center;">
                                Belum ada data resep.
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
