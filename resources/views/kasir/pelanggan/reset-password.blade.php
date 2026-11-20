<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password Pelanggan - Kedai Kopi Senja</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            background: #f5f5f5;
        }

        .sidebar {
            width: 248px;
            min-height: 100vh;
            background: #3b2922;
            color: white;
            padding: 25px 18px;
        }

        .logo {
            text-align: center;
            margin-bottom: 35px;
            font-size: 20px;
            font-weight: bold;
        }

        .logo span {
            display: block;
            font-size: 14px;
            margin-top: 5px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 8px;
            border-radius: 7px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #795548;
        }

        .logout {
            margin-top: 35px;
            background: #a83232;
            text-align: center;
        }

        .content {
            flex: 1;
            padding: 35px;
        }

        h1 {
            color: #3b2922;
            margin-bottom: 10px;
        }

        .description {
            color: #777;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            max-width: 950px;
        }

        .card h2 {
            color: #3b2922;
            margin-bottom: 20px;
            font-size: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #f7f2ef;
            color: #3b2922;
        }

        .empty {
            text-align: center;
            color: #888;
            padding: 25px;
        }

        .status {
            color: #795548;
            font-weight: bold;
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
    </style>
</head>

<body>

    <aside class="sidebar">
        <div class="logo">
            ☕ Kedai
            <span>Kopi Senja</span>
        </div>

        <a href="{{ route('kasir.dashboard') }}">Dashboard</a>
        <a href="{{ route('kasir.menu.index') }}">Daftar Menu</a>
        <a href="{{ route('pesanan.index') }}">Pengelolaan Pesanan</a>
        <a href="{{ route('kasir.pelanggan.index') }}">Data Pelanggan</a>
        <a href="{{ route('kasir.pelanggan.reset') }}" class="active">Reset Password Pelanggan</a>

        <a href="{{ route('logout') }}"
           class="logout"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
    </aside>

    <main class="content">
        <h1>Reset Password Pelanggan</h1>

        <p class="description">
            Kelola permintaan reset password pelanggan yang lupa kata sandi.
        </p>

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

        <div class="card">
            <h2>Daftar Pelanggan</h2>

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
                            <td class="status">
                                @if($pelanggan->harus_ganti_password)
                                    Wajib ganti password
                                @else
                                    Aktif
                                @endif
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

            <div class="note">
                <strong>Informasi:</strong>
                Password sementara dibuat otomatis oleh sistem.
                Pelanggan harus mengganti password saat login berikutnya.
            </div>
        </div>
    </main>

</body>
</html>
