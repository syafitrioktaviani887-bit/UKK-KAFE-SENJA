<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Bahan - Kedai Kopi Senja</title>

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

        /* KONTEN */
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
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
        }

        .content {
            background: white;
            padding: 28px;
            border-radius: 11px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .toolbar h2 {
            margin: 0 0 8px;
        }

        button, .btn {
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
        }

        .btn-api {
            background: #795548;
            color: white;
        }

        .btn-api:hover {
            background: #3b2922;
        }

        .btn-supplier {
            background: #287a50;
            color: white;
        }

        .btn-supplier:hover {
            background: #1e603e;
        }

        .btn-edit {
            background: #d9a441;
            color: white;
        }

        .btn-hapus {
            background: #c0392b;
            color: white;
        }

        .supplier-form {
            display: inline-block;
            margin: 0;
        }

        .supplier-info {
            margin-top: 10px;
            color: #666;
            font-size: 12px;
        }

        /* PENCARIAN */
        .search-box {
            margin-bottom: 20px;
        }

        .search-box label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #3b2922;
        }

        .search-input-wrapper {
            position: relative;
            max-width: 500px;
        }

        .search-input {
            width: 100%;
            padding: 12px 42px 12px 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }

        .search-input:focus {
            border-color: #795548;
            box-shadow: 0 0 0 2px rgba(121,85,72,0.12);
        }

        .search-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #795548;
            pointer-events: none;
        }

        .search-info {
            color: #777;
            font-size: 12px;
            margin-top: 7px;
        }

        /* IMPORT CSV */
        .import-box {
            background: #faf8f6;
            border: 1px solid #e0d5cf;
            border-radius: 8px;
            padding: 18px;
            margin-bottom: 22px;
            scroll-margin-top: 20px;
        }

        .import-box h3 {
            margin-top: 0;
            color: #3b2922;
        }

        .import-form {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .import-form input[type="file"] {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background: white;
            max-width: 100%;
        }

        /* HASIL IMPORT */
        .hasil-import {
            background: #e8f5e9;
            color: #1b5e20;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .hasil-import h3 {
            margin-top: 0;
        }

        .hasil-import ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        /* HASIL SUPPLIER */
        .hasil-supplier {
            background: #e8f5e9;
            color: #1b5e20;
            padding: 16px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .hasil-supplier h3 {
            margin: 0 0 10px;
        }

        .hasil-supplier p {
            margin: 6px 0;
            font-size: 14px;
        }

        .hasil-supplier-gagal {
            background: #f8d7da;
            color: #842029;
            padding: 14px;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 950px;
        }

        th, td {
            padding: 12px 10px;
            border: 1px solid #ddd;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #3b2922;
            color: white;
        }

        tr:hover {
            background: #fafafa;
        }

        .aksi {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .alert {
            padding: 12px;
            background: #d4edda;
            color: #155724;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .error {
            padding: 12px;
            background: #f8d7da;
            color: #842029;
            margin-bottom: 15px;
            border-radius: 5px;
        }

        .info {
            color: #666;
            font-size: 13px;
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
        <h1>Data Bahan</h1>
        <p>Manager: {{ auth()->user()->name }}</p>
    </div>

    <div class="content">

        <div class="toolbar">
            <div>
                <h2>Daftar Bahan</h2>
                <p class="info">Semua bahan dalam satu tabel.</p>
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

        <!-- HASIL SINKRONISASI SUPPLIER -->
        @if(session('supplier'))
            @php
                $hasilSupplier = session('supplier');
            @endphp

            @if($hasilSupplier['success'])
                <div class="hasil-supplier">
                    <h3>✓ Sinkronisasi Supplier Berhasil</h3>

                    <p>
                        {{ $hasilSupplier['message'] ?? 'Harga bahan berhasil diperbarui.' }}
                    </p>

                    <p>
                        <strong>Bahan baru:</strong>
                        {{ $hasilSupplier['baru'] ?? 0 }}
                    </p>

                    <p>
                        <strong>Bahan diperbarui:</strong>
                        {{ $hasilSupplier['diperbarui'] ?? 0 }}
                    </p>

                    <p>
                        <strong>Data dilewati:</strong>
                        {{ $hasilSupplier['dilewati'] ?? 0 }}
                    </p>
                </div>
            @else
                <div class="hasil-supplier-gagal">
                    <strong>Sinkronisasi Supplier Gagal</strong>
                    <p>
                        {{ $hasilSupplier['message'] ?? 'Tidak dapat mengambil harga dari supplier.' }}
                    </p>
                </div>
            @endif
        @endif

        @if(session('hasil_import'))
            <div class="hasil-import">
                <h3>Hasil Import CSV</h3>

                <p>
                    <strong>Berhasil diimpor:</strong>
                    {{ session('hasil_import')['berhasil'] }} bahan
                </p>

                <p>
                    <strong>Dilewati:</strong>
                    {{ session('hasil_import')['dilewati'] }} baris
                </p>

                @if(count(session('hasil_import')['detail']) > 0)
                    <strong>Detail data yang dilewati:</strong>

                    <ul>
                        @foreach(session('hasil_import')['detail'] as $detail)
                            <li>{{ $detail }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

        <!-- PENCARIAN DATA BAHAN -->
        <div class="search-box">

            <label for="searchBahan">Cari Data Bahan</label>

            <div class="search-input-wrapper">
                <input
                    type="search"
                    id="searchBahan"
                    class="search-input"
                    placeholder="Cari berdasarkan nama atau kode bahan..."
                    autocomplete="off"
                >

                <span class="search-icon">🔍</span>
            </div>

            <p class="search-info">
                Ketik nama bahan atau kode bahan untuk mencari data.
            </p>

        </div>

        <!-- TOMBOL SUPPLIER DAN IMPORT CSV -->
        <div class="toolbar">

            <div>
                <h3 style="margin: 0 0 7px;">Pengelolaan Data Bahan</h3>
                <p class="info" style="margin: 0;">
                    Import bahan atau perbarui harga melalui Supplier.
                </p>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap;">

                <!-- TOMBOL SUPPLIER -->
                <form
                    action="{{ route('manager.supplier.ambil_harga') }}"
                    method="POST"
                    class="supplier-form"
                    onsubmit="return confirm('Ambil harga terbaru dari Supplier dan perbarui Data Bahan?')">

                    @csrf

                    <button type="submit" class="btn btn-supplier">
                        ↻ Supplier
                    </button>

                </form>

                <a href="#import-csv" class="btn btn-api">
                    Import CSV
                </a>

            </div>

        </div>

        <p class="supplier-info">
            Klik Supplier untuk mengambil harga terbaru dari API perusahaan.
        </p>

        <!-- FORM IMPORT CSV -->
        <div class="import-box" id="import-csv">

            <h3>Import Data Bahan dari CSV</h3>

            <p class="info">
                Pilih file bahan.csv dari folder Data_Awal UKK.
                Format file harus sesuai dengan template yang disediakan.
            </p>

            <form
                action="{{ route('manager.bahan.import') }}"
                method="POST"
                enctype="multipart/form-data"
                class="import-form">

                @csrf

                <input
                    type="file"
                    name="file_csv"
                    accept=".csv,.txt"
                    required
                >

                <button type="submit" class="btn btn-api">
                    Import CSV
                </button>

            </form>

            @error('file_csv')
                <p style="color: #c0392b; font-size: 13px;">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- TABEL DATA BAHAN -->
        <div class="table-wrapper">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Bahan</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Stok Minimum</th>
                        <th>Harga</th>
                        <th>Diperbarui Pada</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="tabelBahanBody">

                    @forelse($bahans as $bahan)
                        <tr
                            class="baris-bahan"
                            data-kode="{{ strtolower($bahan->kode_supplier ?? '') }}"
                            data-nama="{{ strtolower($bahan->nama_bahan) }}"
                        >
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $bahan->kode_supplier ?? '-' }}</td>

                            <td>{{ $bahan->nama_bahan }}</td>

                            <td>
                                {{ rtrim(rtrim(number_format((float)$bahan->stok, 2, ',', ''), '0'), ',') }}
                            </td>

                            <td>{{ $bahan->satuan_dasar }}</td>

                            <td>
                                {{ rtrim(rtrim(number_format((float)$bahan->stok_minimum, 2, ',', ''), '0'), ',') }}
                            </td>

                            <td>
                                {{ $bahan->harga_terakhir !== null
                                    ? 'Rp ' . number_format((float) $bahan->harga_terakhir, 0, ',', '.')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $bahan->tanggal_harga_terakhir
                                    ? \Carbon\Carbon::parse($bahan->tanggal_harga_terakhir)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <div class="aksi">

                                    <a href="{{ route('manager.bahan.edit', $bahan->id_bahan) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('manager.bahan.destroy', $bahan->id_bahan) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus bahan ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr id="dataKosong">
                            <td colspan="9" style="text-align:center">
                                Belum ada data bahan.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="bahanTidakDitemukan" style="display:none;">
                        <td colspan="9" style="text-align:center">
                            Bahan tidak ditemukan.
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>

    </div>

</main>

<!-- JAVASCRIPT PENCARIAN -->
<script>
    const searchBahan = document.getElementById('searchBahan');
    const barisBahan = document.querySelectorAll('.baris-bahan');
    const bahanTidakDitemukan = document.getElementById('bahanTidakDitemukan');
    const dataKosong = document.getElementById('dataKosong');

    searchBahan.addEventListener('input', function () {

        const kataKunci = this.value.toLowerCase().trim();

        let jumlahDitemukan = 0;

        barisBahan.forEach(function (baris) {

            const kode = baris.dataset.kode || '';
            const nama = baris.dataset.nama || '';

            const cocok =
                kode.includes(kataKunci) ||
                nama.includes(kataKunci);

            if (cocok) {
                baris.style.display = '';
                jumlahDitemukan++;

                baris.querySelector('td').textContent = jumlahDitemukan;
            } else {
                baris.style.display = 'none';
            }

        });

        if (barisBahan.length > 0 && jumlahDitemukan === 0) {
            bahanTidakDitemukan.style.display = '';
        } else {
            bahanTidakDitemukan.style.display = 'none';
        }

        if (dataKosong) {
            dataKosong.style.display = kataKunci === '' ? '' : 'none';

            if (kataKunci !== '') {
                bahanTidakDitemukan.style.display = '';
            }
        }

    });
</script>

</body>
</html>
