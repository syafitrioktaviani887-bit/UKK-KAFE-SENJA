<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menu - Kopi Senja</title>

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

        .sidebar nav a {
            display: block;
            padding: 14px;
            margin-bottom: 8px;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-size: 15px;
        }

        .sidebar nav a:hover,
        .sidebar nav a.active {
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
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 35px;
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

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        h3 {
            margin-top: 0;
        }

        /* FORM TAMBAH MENU */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        button {
            padding: 11px 17px;
            background: #3b2922;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #795548;
        }

        .form-button {
            margin-top: 20px;
        }

        hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 25px 0;
        }

        /* IMPORT CSV */
        .import-box {
            background: #faf8f6;
            border: 1px solid #e0d5cf;
            border-radius: 8px;
            padding: 18px;
        }

        .import-box p {
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .import-form {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .import-form input {
            max-width: 400px;
            background: white;
        }

        .import-result {
            margin-top: 15px;
            padding: 14px;
            background: #e8f5e9;
            color: #1b5e20;
            border-radius: 6px;
        }

        .import-result p {
            margin: 7px 0;
        }

        .import-result ul {
            margin-bottom: 0;
            padding-left: 20px;
        }

        /* TABEL */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 950px;
            margin-top: 15px;
        }

        th, td {
            padding: 12px 10px;
            border: 1px solid #ddd;
            text-align: left;
            white-space: nowrap;
            vertical-align: middle;
        }

        th {
            background: #3b2922;
            color: white;
        }

        tr:hover {
            background: #fafafa;
        }

        /* TOMBOL AKSI */
        .aksi-menu {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .btn-aksi {
            display: inline-block;
            padding: 9px 13px;
            border: none;
            border-radius: 5px;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            white-space: nowrap;
        }

        .btn-edit {
            background: #d9a441;
        }

        .btn-edit:hover {
            background: #b8862e;
        }

        .btn-danger {
            background: #c0392b;
        }

        .btn-danger:hover {
            background: #842029;
        }

        /* FORM EDIT */
        .edit-menu {
            position: relative;
        }

        .edit-menu summary {
            list-style: none;
        }

        .edit-menu summary::-webkit-details-marker {
            display: none;
        }

        .form-edit {
            display: none;
            position: absolute;
            top: 32px;
            right: 0;
            z-index: 20;
            width: 260px;
            min-width: 260px;
            padding: 16px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            white-space: normal;
        }

        .edit-menu[open] .form-edit {
            display: block;
        }

        .form-edit p {
            margin: 8px 0 12px;
        }

        .form-edit label {
            display: block;
            margin-bottom: 5px;
            font-size: 13px;
            font-weight: bold;
        }

        .form-edit input,
        .form-edit select {
            width: 100%;
            padding: 9px;
            font-size: 13px;
        }

        .form-delete {
            margin: 0;
        }

        /* NOTIFIKASI */
        .success {
            color: #155724;
            background: #d4edda;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .error {
            color: #842029;
            background: #f8d7da;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        /* RESPONSIVE */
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
            <h1>Data Menu</h1>
            <span>Manager: {{ Auth::user()->name }}</span>
        </div>

        <div class="content">

            <!-- NOTIFIKASI -->
            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error">
                    <strong>Data belum berhasil diproses:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- IMPORT CSV MENU -->
            <h2>Import Data Menu</h2>

            <div class="import-box" id="import-menu">

                <p>
                    Upload file <strong>menu.csv</strong> untuk memasukkan
                    data menu secara otomatis.
                    Data menu yang sudah terdaftar tidak akan ditimpa.
                </p>

                <form
                    action="{{ route('manager.menu.import') }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="import-form"
                >
                    @csrf

                    <input
                        type="file"
                        name="file_csv"
                        accept=".csv,.txt"
                        required
                    >

                    <button type="submit">
                        Import Menu
                    </button>
                </form>

                @if (session('hasil_import_menu'))
                    <div class="import-result">

                        <strong>Hasil Import Menu</strong>

                        <p>
                            Berhasil diimpor:
                            {{ session('hasil_import_menu.berhasil') }} data
                        </p>

                        <p>
                            Dilewati:
                            {{ session('hasil_import_menu.dilewati') }} data
                        </p>

                        @if (!empty(session('hasil_import_menu.detail')))
                            <strong>Detail:</strong>

                            <ul>
                                @foreach (session('hasil_import_menu.detail') as $detail)
                                    <li>{{ $detail }}</li>
                                @endforeach
                            </ul>
                        @endif

                    </div>
                @endif

            </div>

            <hr>

            <!-- FORM TAMBAH MENU -->
            <h2>Tambah Menu</h2>

            <form action="{{ route('manager.menu.store') }}" method="POST">
                @csrf

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Menu</label>

                        <input
                            type="text"
                            name="nama_menu"
                            value="{{ old('nama_menu') }}"
                            placeholder="Contoh: Kopi Susu"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Harga</label>

                        <input
                            type="number"
                            name="harga"
                            value="{{ old('harga') }}"
                            min="0"
                            placeholder="Masukkan harga"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>

                        <textarea
                            name="deskripsi"
                            placeholder="Deskripsi menu"
                        >{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Status Menu</label>

                        <select name="status_aktif" required>
                            <option value="1">Aktif</option>
                            <option value="0">Tidak Aktif</option>
                        </select>
                    </div>

                </div>

                <div class="form-button">
                    <button type="submit">
                        + Tambah Menu
                    </button>
                </div>

            </form>

            <hr>

            <!-- DAFTAR MENU -->
            <h2>Daftar Menu</h2>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Menu</th>
                            <th>Deskripsi</th>
                            <th>Harga Jual</th>
                            <th>HPP</th>
                            <th>Keuntungan</th>
                            <th>Margin</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($menus as $menu)

                            <tr>
                                <td>{{ $loop->iteration }}</td>

                                <td>{{ $menu->nama_menu }}</td>

                                <td>{{ $menu->deskripsi ?? '-' }}</td>

                                <td>
                                    Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    @if ($menu->hpp !== null)
                                        Rp {{ number_format($menu->hpp, 2, ',', '.') }}
                                    @else
                                        Belum lengkap
                                    @endif
                                </td>

                                <td>
                                    @if ($menu->keuntungan !== null)
                                        Rp {{ number_format($menu->keuntungan, 2, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if ($menu->margin !== null)
                                        {{ number_format($menu->margin, 2, ',', '.') }}%
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    {{ $menu->status_aktif ? 'Aktif' : 'Tidak Aktif' }}
                                </td>

                                <!-- AKSI -->
                                <td>
                                    <div class="aksi-menu">

                                        <!-- EDIT -->
                                        <details class="edit-menu">

                                            <summary class="btn-aksi btn-edit">
                                                Edit
                                            </summary>

                                            <form
                                                action="{{ route('manager.menu.update', $menu->id_menu) }}"
                                                method="POST"
                                                class="form-edit"
                                            >
                                                @csrf
                                                @method('PUT')

                                                <p>
                                                    <label>Nama Menu</label>

                                                    <input
                                                        type="text"
                                                        name="nama_menu"
                                                        value="{{ $menu->nama_menu }}"
                                                        required
                                                    >
                                                </p>

                                                <p>
                                                    <label>Deskripsi</label>

                                                    <input
                                                        type="text"
                                                        name="deskripsi"
                                                        value="{{ $menu->deskripsi }}"
                                                    >
                                                </p>

                                                <p>
                                                    <label>Harga</label>

                                                    <input
                                                        type="number"
                                                        name="harga"
                                                        value="{{ $menu->harga }}"
                                                        min="0"
                                                        required
                                                    >
                                                </p>

                                                <p>
                                                    <label>Status</label>

                                                    <select name="status_aktif" required>
                                                        <option value="1"
                                                            {{ $menu->status_aktif ? 'selected' : '' }}>
                                                            Aktif
                                                        </option>

                                                        <option value="0"
                                                            {{ !$menu->status_aktif ? 'selected' : '' }}>
                                                            Tidak Aktif
                                                        </option>
                                                    </select>
                                                </p>

                                                <button type="submit" class="btn-aksi">
                                                    Simpan Perubahan
                                                </button>

                                            </form>

                                        </details>

                                        <!-- HAPUS -->
                                        <form
                                            action="{{ route('manager.menu.destroy', $menu->id_menu) }}"
                                            method="POST"
                                            class="form-delete"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-aksi btn-danger">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" style="text-align: center;">
                                    Belum ada data menu yang tersedia.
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
