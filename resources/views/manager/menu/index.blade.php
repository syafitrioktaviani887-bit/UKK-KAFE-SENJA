<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menu - Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
        }

        /* SIDEBAR */
        .sidebar {
            width: 248px;
            height: 100vh;
            background: #3b2922;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 25px;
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
        }

        h2 {
            margin-top: 0;
            margin-bottom: 20px;
        }

        h3 {
            margin-top: 0;
        }

        /* FORM */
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

        input,
        textarea,
        select {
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

        .btn-danger {
            background: #b02a37;
        }

        .btn-danger:hover {
            background: #842029;
        }

        .form-button {
            margin-top: 20px;
        }

        hr {
            border: none;
            border-top: 1px solid #ccc;
            margin: 25px 0;
        }

        /* TABEL */
        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            min-width: 950px;
        }

        th,
        td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #3b2922;
            color: white;
        }

        .form-edit {
            min-width: 180px;
        }

        .form-edit p {
            margin: 8px 0;
        }

        .form-delete {
            margin-top: 10px;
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

            <h2>Tambah Menu</h2>

            @if (session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error">
                    <strong>Data belum berhasil disimpan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORM TAMBAH MENU -->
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
                    <button type="submit">+ Tambah Menu</button>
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
                            <th>Aksi / Edit</th>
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

                                <td>

                                    <!-- FORM EDIT -->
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

                                        <button type="submit">
                                            Simpan Perubahan
                                        </button>
                                    </form>

                                    <!-- FORM HAPUS -->
                                    <form
                                        action="{{ route('manager.menu.destroy', $menu->id_menu) }}"
                                        method="POST"
                                        class="form-delete"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-danger">
                                            Hapus
                                        </button>
                                    </form>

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
