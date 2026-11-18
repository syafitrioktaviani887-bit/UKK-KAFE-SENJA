<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Bahan - Kedai Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f5f5f5;
            display: flex;
        }

        .sidebar {
            width: 230px;
            min-height: 100vh;
            background: #3b2922;
            padding: 25px 15px;
            color: white;
            flex-shrink: 0;
            position: relative;
        }

        .logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo div {
            font-size: 50px;
        }

        .menu a {
            display: block;
            padding: 13px;
            margin-bottom: 10px;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .menu a:hover,
        .menu a.active {
            background: #795548;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 15px;
            right: 15px;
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
            flex: 1;
            padding: 35px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 700px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 17px;
        }

        label {
            display: block;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        input[readonly] {
            background: #eee;
            color: #555;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        .btn-simpan {
            background: #3b2922;
            color: white;
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 22px;
        }

        .btn-kembali {
            display: inline-block;
            padding: 11px 18px;
            background: #ddd;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 22px;
        }

        .info {
            font-size: 12px;
            color: #777;
            margin-top: 6px;
        }

        @media(max-width: 700px) {
            .form-grid {
                grid-template-columns: 1fr;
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
        <a href="{{ route('manager.dashboard') }}">Dashboard</a>
        <a href="{{ route('manager.bahan.index') }}" class="active">Data Bahan</a>
        <a href="{{ route('manager.menu.index') }}">Data Menu</a>
        <a href="{{ route('manager.resep.index') }}">Data Resep</a>
        <a href="{{ route('manager.stok_masuk.index') }}">Stok Masuk</a>
        <a href="{{ route('manager.laporan.index') }}">Laporan</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</aside>

<main class="main">

    <h1>Edit Data Bahan</h1>

    <div class="content">

        <h2>{{ $bahan->nama_bahan }}</h2>
        <p>Perbarui harga, stok, dan stok minimum bahan.</p>

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('manager.bahan.update', $bahan->id_bahan) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="form-grid">

                <div>
                    <label>Kode Supplier</label>
                    <input type="text"
                           value="{{ $bahan->kode_supplier ?? '-' }}"
                           readonly>
                </div>

                <div>
                    <label>Nama Bahan</label>
                    <input type="text"
                           value="{{ $bahan->nama_bahan }}"
                           readonly>
                </div>

                <div>
                    <label>Satuan</label>
                    <input type="text"
                           value="{{ $bahan->satuan_dasar }}"
                           readonly>
                </div>

                <div>
                    <label>Harga Terakhir (Rp)</label>
                    <input type="number"
                           name="harga_terakhir"
                           min="0"
                           step="0.01"
                           value="{{ old('harga_terakhir', $bahan->harga_terakhir) }}"
                           placeholder="Masukkan harga bahan">
                    <p class="info">Harga dapat diubah secara manual.</p>
                </div>

                <div>
                    <label>Diperbarui Pada</label>
                    <input type="text"
                           value="{{ $bahan->tanggal_harga_terakhir
                                ? \Carbon\Carbon::parse($bahan->tanggal_harga_terakhir)->format('d-m-Y')
                                : '-' }}"
                           readonly>
                </div>

                <div>
                    <label>Stok</label>
                    <input type="number"
                           name="stok"
                           min="0"
                           step="0.01"
                           value="{{ old('stok', $bahan->stok) }}"
                           required>
                </div>

                <div>
                    <label>Stok Minimum</label>
                    <input type="number"
                           name="stok_minimum"
                           min="0"
                           step="0.01"
                           value="{{ old('stok_minimum', $bahan->stok_minimum) }}"
                           required>
                </div>

            </div>

            <button type="submit" class="btn-simpan">
                Simpan Perubahan
            </button>

            <a href="{{ route('manager.bahan.index') }}"
               class="btn-kembali">
                Kembali
            </a>

        </form>

    </div>

</main>

</body>
</html>
