<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Menu - Kedai Kopi Senja</title>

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
            padding: 25px;
            border-radius: 11px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
            gap: 20px;
        }

        .menu-card {
            border: 1px solid #eee;
            border-radius: 9px;
            padding: 20px;
            background: white;
        }

        .menu-card h3 {
            margin: 0 0 10px;
            color: #3b2922;
            font-size: 18px;
        }

        .kategori {
            display: inline-block;
            background: #eee5e0;
            color: #795548;
            padding: 5px 9px;
            border-radius: 5px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        .deskripsi {
            color: #777;
            font-size: 13px;
            line-height: 1.5;
            min-height: 40px;
        }

        .harga {
            font-size: 18px;
            font-weight: bold;
            color: #3b2922;
            margin: 15px 0 10px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .tersedia {
            background: #d4edda;
            color: #155724;
        }

        .habis {
            background: #fff3cd;
            color: #856404;
        }

        .tidak-aktif {
            background: #f8d7da;
            color: #721c24;
        }

        .empty {
            text-align: center;
            padding: 35px;
            color: #888;
            background: white;
            border-radius: 8px;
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

<aside class="sidebar">

    <div class="logo">
        <div>☕</div>
        <p>Kedai</p>
        <h2>Kopi Senja</h2>
    </div>

    <nav class="menu">

        <a href="{{ route('kasir.dashboard') }}">Dashboard</a>
        <a href="{{ route('kasir.menu.index') }}" class="active">Daftar Menu</a>
        <a href="{{ route('pesanan.index') }}">Pengelolaan Pesanan</a>
        <a href="{{ route('kasir.pelanggan.index') }}">Data Pelanggan</a>
        <a href="{{ route('kasir.pelanggan.reset') }}">Reset Password Pelanggan</a>

    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>

</aside>

<main class="main">

    <div class="header">
        <h1>Daftar Menu</h1>
        <p>Daftar menu dan harga jual Kedai Kopi Senja.</p>
    </div>

    <div class="card">

        @if($menus->count() > 0)

            <div class="menu-grid">

                @foreach($menus as $menu)

                    <div class="menu-card">

                        <h3>{{ $menu->nama_menu }}</h3>

                        <span class="kategori">
                            {{ $menu->kategori ?? 'Tanpa Kategori' }}
                        </span>

                        <p class="deskripsi">
                            {{ $menu->deskripsi ?? 'Tidak ada deskripsi.' }}
                        </p>

                        <div class="harga">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </div>

                        @if($menu->status_stok === 'Tidak Aktif')

                            <span class="status tidak-aktif">
                                Tidak Aktif
                            </span>

                        @elseif($menu->status_stok === 'Habis')

                            <span class="status habis">
                                Habis
                            </span>

                        @else

                            <span class="status tersedia">
                                Tersedia
                            </span>

                        @endif

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty">
                Belum ada data menu.
            </div>

        @endif

    </div>

</main>

</body>
</html>
