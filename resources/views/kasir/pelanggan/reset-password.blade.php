<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Pelanggan - Kedai Kopi Senja</title>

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

        .main {
            margin-left: 248px;
            padding: 30px 34px;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            margin: 0 0 8px;
            font-size: 30px;
            color: #333;
        }

        .header p {
            margin: 0;
            color: #777;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .section h2 {
            margin: 0 0 20px;
            font-size: 20px;
            color: #3b2922;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #f8f5f3;
            color: #3b2922;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            background: #eee;
            color: #795548;
        }

        .btn-reset {
            background: #795548;
            color: white;
            border: none;
            padding: 9px 13px;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-reset:hover {
            background: #5d4037;
        }

        .alert {
            background: #e8f5e9;
            color: #256029;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            line-height: 1.7;
        }

        .password {
            display: inline-block;
            background: white;
            padding: 7px 12px;
            border: 1px dashed #795548;
            border-radius: 5px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .note {
            margin-top: 20px;
            padding: 15px;
            background: #fff8e7;
            border-radius: 7px;
            color: #765b27;
            font-size: 13px;
            line-height: 1.6;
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

        @media(max-width: 550px) {
            .main {
                overflow-x: auto;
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
        <a href="{{ route('kasir.dashboard') }}">Dashboard</a>
        <a href="{{ route('kasir.menu.index') }}">Daftar Menu</a>
        <a href="{{ route('pesanan.index') }}">Pengelolaan Pesanan</a>
        <a href="{{ route('kasir.pelanggan.index') }}">Data Pelanggan</a>
        <a href="{{ route('kasir.pelanggan.reset') }}" class="active">Reset Password Pelanggan</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</aside>

<main class="main">

    <div class="header">
        <h1>Reset Password Pelanggan</h1>
        <p>Kelola permintaan reset password pelanggan yang lupa kata sandi.</p>
    </div>

    @if(session('password_sementara'))
        <div class="alert">
            <strong>Reset password berhasil!</strong><br>
            Nama pelanggan: {{ session('nama_pelanggan') }}<br>
            Password sementara:
            <span class="password">{{ session('password_sementara') }}</span>
            <br>
            Sampaikan password ini secara pribadi kepada pelanggan.
            Pelanggan wajib mengganti password saat login berikutnya.
        </div>
    @endif

    <div class="section">

        <h2>Daftar Pelanggan</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pelanggan</th>
                        <th>Nomor HP</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pelanggans as $index => $pelanggan)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pelanggan->nama_pelanggan }}</td>
                            <td>{{ $pelanggan->no_hp }}</td>
                            <td>
                                <span class="status">
                                    @if($pelanggan->harus_ganti_password)
                                        Wajib ganti password
                                    @else
                                        Aktif
                                    @endif
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('kasir.pelanggan.reset.process', $pelanggan->id_pelanggan) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin mereset password pelanggan ini?')">
                                    @csrf
                                    <button type="submit" class="btn-reset">
                                        Reset Password
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada pelanggan yang mendaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="note">
            <strong>Informasi:</strong>
            Password sementara dibuat otomatis oleh sistem.
            Pelanggan harus mengganti password saat login berikutnya.
        </div>

    </div>

</main>

</body>
</html>
