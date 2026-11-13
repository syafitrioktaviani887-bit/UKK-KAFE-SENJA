<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Manager - Kedai Kopi Senja</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f5f5;
            display: flex;
            min-height: 100vh;
        }

     
        .sidebar {
            width: 230px;
            background: #3b2922;
            color: white;
            padding: 25px 15px;
            min-height: 100vh;
        }

        .logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo .icon {
            font-size: 55px;
        }

        .logo h2 {
            font-size: 22px;
            margin-top: 8px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 10px;
            border-radius: 6px;
        }

        .menu a:hover,
        .menu a.active {
            background: #795548;
        }

       
        .main-content {
            flex: 1;
            padding: 35px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 28px;
        }

        .profile {
            background: white;
            padding: 10px 18px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

      
        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 45px;
        }

        .card {
            background: white;
            padding: 25px 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .card .icon {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .card h3 {
            font-size: 15px;
            font-weight: normal;
            color: #555;
        }

        .card p {
            font-size: 35px;
            font-weight: bold;
            margin-top: 15px;
            color: #3b2922;
        }

       
        .stock-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 750px;
            margin-left: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .stock-section h2 {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background: #e9e9e9;
        }

        tr:nth-child(even) {
            background: #f5f5f5;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 150px;
            }

            .main-content {
                padding: 15px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>

<body>

 
    <aside class="sidebar">

        <div class="logo">
            <div class="icon">☕</div>
            <p>Kedai</p>
            <h2>Kopi Senja</h2>
        </div>

        <nav class="menu">
            <a href="{{ route('manager.dashboard') }}" class="active">Dashboard</a>
            <a href="#">Data Bahan</a>
            <a href="#">Data Menu</a>
            <a href="#">Data Resep</a>
            <a href="#">Stok Masuk</a>
            <a href="#">Laporan</a>
            <a href="#">Import CSV</a>
        </nav>

    </aside>

    
    <main class="main-content">

        <div class="header">
            <h1>Dashboard Manager</h1>

            <div class="profile">
                {{ auth()->user()->name }} ▼
            </div>
        </div>

      
        <div class="cards">

            <div class="card">
                <div class="icon">🫘</div>
                <h3>Total Bahan</h3>
                <p>50</p>
            </div>

            <div class="card">
                <div class="icon">☰</div>
                <h3>Total Menu</h3>
                <p>20</p>
            </div>

            <div class="card">
                <div class="icon">🛒</div>
                <h3>Pesanan Hari Ini</h3>
                <p>120</p>
            </div>

            <div class="card">
                <div class="icon">📉</div>
                <h3>Stok Menipis</h3>
                <p>3</p>
            </div>

        </div>


        <section class="stock-section">

            <h2>Stok Menipis</h2>

            <table>
                <thead>
                    <tr>
                        <th>Nama Bahan</th>
                        <th>Stok</th>
                        <th>Stok Minimum</th>
                    </tr>
                </thead>

               
                <tbody>
                    <tr>
                        <td>Susu</td>
                        <td>1.000 ml</td>
                        <td>2.000 ml</td>
                    </tr>

                    <tr>
                        <td>Kopi</td>
                        <td>500 g</td>
                        <td>1.000 g</td>
                    </tr>

                    <tr>
                        <td>Gula</td>
                        <td>1.000 g</td>
                        <td>2.000 g</td>
                    </tr>
                </tbody>

            </table>

        </section>

    </main>

</body>
</html>
