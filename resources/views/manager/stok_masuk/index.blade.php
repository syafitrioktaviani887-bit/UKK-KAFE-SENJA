<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok Masuk - Kedai Kopi Senja</title>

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
            top: 0;
            left: 0;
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

        .info {
            color: #666;
            font-size: 13px;
            margin: -10px 0 20px;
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
            background: #795548;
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
            min-width: 750px;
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

        /* TOMBOL AKSI */
        .btn-edit {
            background: #d9a441;
            margin-bottom: 8px;
        }

        .btn-delete {
            background: #c0392b;
        }

        .btn-batal {
            background: #777;
            margin-left: 8px;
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

        /* FORM EDIT */
        .form-edit {
            display: none;
            background: #faf7f5;
            padding: 22px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin: 25px 0;
            scroll-margin-top: 20px;
        }

        .form-edit.active {
            display: block;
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
        <h1>Stok Masuk</h1>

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

    <!-- CARD STOK MASUK -->
    <div class="card">

        <h2>Tambah Stok Masuk</h2>

        <form action="{{ route('manager.stok_masuk.store') }}" method="POST">
            @csrf

            <div class="form-grid">

                <div>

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

                    <div class="form-group">
                        <label>Jumlah Masuk</label>

                        <input
                            type="number"
                            name="jumlah_masuk"
                            step="0.01"
                            min="0.01"
                            value="{{ old('jumlah_masuk') }}"
                            placeholder="Contoh: 500"
                            required
                        >
                    </div>

                </div>

                <div>

                    <div class="form-group">
                        <label>Harga Beli (Rp)</label>

                        <input
                            type="number"
                            name="harga_beli"
                            step="0.01"
                            min="0"
                            value="{{ old('harga_beli') }}"
                            placeholder="Contoh: 25000"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Tanggal Masuk</label>

                        <input
                            type="date"
                            name="tanggal_masuk"
                            value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                            required
                        >
                    </div>

                </div>

            </div>

            <button type="submit">+ Tambah Stok</button>

        </form>

        <hr>

        <!-- FORM EDIT -->
        <div class="form-edit" id="formEdit">

            <h2>Edit Stok Masuk</h2>

            <form id="editForm" method="POST">
                @csrf
                @method('PUT')

                <div class="form-grid">

                    <div>

                        <div class="form-group">
                            <label>Pilih Bahan</label>

                            <select name="id_bahan" id="editBahan" required>
                                @foreach($bahans as $bahan)
                                    <option value="{{ $bahan->id_bahan }}">
                                        {{ $bahan->nama_bahan }}
                                        ({{ $bahan->satuan_dasar }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Jumlah Masuk</label>

                            <input
                                type="number"
                                name="jumlah_masuk"
                                id="editJumlah"
                                step="0.01"
                                min="0.01"
                                required
                            >
                        </div>

                    </div>

                    <div>

                        <div class="form-group">
                            <label>Harga Beli (Rp)</label>

                            <input
                                type="number"
                                name="harga_beli"
                                id="editHarga"
                                step="0.01"
                                min="0"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Tanggal Masuk</label>

                            <input
                                type="date"
                                name="tanggal_masuk"
                                id="editTanggal"
                                required
                            >
                        </div>

                    </div>

                </div>

                <button type="submit">Simpan Perubahan</button>

                <button
                    type="button"
                    class="btn-batal"
                    onclick="tutupEdit()">
                    Batal
                </button>

            </form>

        </div>

        <hr>

        <!-- TABEL RIWAYAT -->
        <h2>Riwayat Stok Masuk</h2>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Masuk</th>
                        <th>Nama Bahan</th>
                        <th>Jumlah Masuk</th>
                        <th>Harga Beli</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($stokMasuks as $index => $stok)
                        <tr>

                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($stok->tanggal_masuk)->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ $stok->bahan->nama_bahan ?? '-' }}
                            </td>

                            <td>
                                {{ rtrim(rtrim(number_format((float)$stok->jumlah_masuk, 2, ',', ''), '0'), ',') }}
                                {{ $stok->bahan->satuan_dasar ?? '' }}
                            </td>

                            <td>
                                Rp {{ number_format((float)$stok->harga_beli, 0, ',', '.') }}
                            </td>

                            <td>

                                <button
                                    type="button"
                                    class="btn-edit"
                                    onclick="bukaEdit(
                                        {{ $stok->id_stok_masuk }},
                                        {{ $stok->id_bahan }},
                                        {{ $stok->jumlah_masuk }},
                                        {{ $stok->harga_beli }},
                                        '{{ $stok->tanggal_masuk }}'
                                    )">
                                    Edit
                                </button>

                                <form
                                    action="{{ route('manager.stok_masuk.destroy', $stok->id_stok_masuk) }}"
                                    method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus riwayat stok masuk ini? Stok bahan juga akan dikurangi.');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Belum ada riwayat stok masuk.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>

        </div>

    </div>

</main>

<script>
    function bukaEdit(id, bahan, jumlah, harga, tanggal) {

        const form = document.getElementById('formEdit');
        const editForm = document.getElementById('editForm');

        editForm.action = '/manager/stok-masuk/' + id;

        document.getElementById('editBahan').value = bahan;
        document.getElementById('editJumlah').value = jumlah;
        document.getElementById('editHarga').value = harga;
        document.getElementById('editTanggal').value = tanggal;

        form.classList.add('active');

        form.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    function tutupEdit() {
        document.getElementById('formEdit').classList.remove('active');
    }
</script>

</body>
</html>
