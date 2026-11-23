<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan - Kedai Kopi Senja</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 30px;
            background: #f5f5f5;
            color: #333;
        }

        .struk {
            max-width: 430px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .header {
            text-align: center;
            border-bottom: 1px dashed #999;
            padding-bottom: 18px;
        }

        .header h2 {
            margin: 8px 0;
            color: #3b2922;
        }

        .header p {
            margin: 5px 0;
            font-size: 13px;
            color: #777;
        }

        .info {
            padding: 15px 0;
            border-bottom: 1px dashed #999;
            font-size: 13px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
            font-size: 12px;
        }

        th {
            text-align: left;
            border-bottom: 1px solid #ddd;
            padding: 9px 3px;
        }

        td {
            padding: 9px 3px;
            border-bottom: 1px solid #eee;
        }

        .angka {
            text-align: right;
        }

        .total {
            border-top: 1px dashed #999;
            padding-top: 12px;
            font-size: 13px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 9px;
            gap: 10px;
        }

        .grand-total {
            font-weight: bold;
            font-size: 17px;
            color: #3b2922;
            border-top: 1px solid #ddd;
            padding-top: 12px;
            margin-top: 12px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px dashed #999;
            font-size: 13px;
            color: #777;
        }

        .tombol {
            max-width: 430px;
            margin: 20px auto;
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .tombol button,
        .tombol a {
            padding: 11px 18px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            color: white;
            font-size: 13px;
        }

        .btn-print {
            background: #218838;
        }

        .btn-kembali {
            background: #795548;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .struk {
                box-shadow: none;
                border-radius: 0;
            }

            .tombol {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="struk">

    <div class="header">
        <div style="font-size:35px;">☕</div>

        <h2>KEDAI KOPI SENJA</h2>

        <p>Terima kasih telah berkunjung</p>
        <p>Struk Pembayaran</p>
    </div>


    <div class="info">

        <div class="info-row">
            <span>No. Pesanan</span>
            <strong>#{{ $pesanan->id_pesanan }}</strong>
        </div>

        <div class="info-row">
            <span>Tanggal</span>
            <strong>
                {{ date('d/m/Y H:i', strtotime($pesanan->tanggal_pesanan)) }}
            </strong>
        </div>

        <div class="info-row">
            <span>Pelanggan</span>
            <strong>
                {{ $pesanan->nama_pelanggan ?? 'Pelanggan' }}
            </strong>
        </div>

        <div class="info-row">
            <span>Nomor Meja</span>
            <strong>{{ $pesanan->nomor_meja }}</strong>
        </div>

        <div class="info-row">
            <span>Pembayaran</span>
            <strong>{{ $pesanan->metode_pembayaran }}</strong>
        </div>

        <div class="info-row">
            <span>Status</span>
            <strong>{{ $pesanan->status }}</strong>
        </div>

    </div>


    <table>

        <thead>
            <tr>
                <th>Menu</th>
                <th class="angka">Qty</th>
                <th class="angka">Subtotal</th>
            </tr>
        </thead>

        <tbody>

            @foreach($pesanan->detailPesanans as $detail)

                <tr>

                    <td>
                        {{ $detail->nama_menu }}

                        <br>

                        <small>
                            Rp {{ number_format($detail->harga_menu, 0, ',', '.') }}
                        </small>
                    </td>

                    <td class="angka">
                        {{ $detail->jumlah }}
                    </td>

                    <td class="angka">
                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>


    <div class="total">

        <div class="total-row">
            <span>Subtotal</span>

            <strong>
                Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}
            </strong>
        </div>

        <div class="total-row">
            <span>Biaya Layanan (5%)</span>

            <strong>
                Rp {{ number_format($pesanan->biaya_layanan, 0, ',', '.') }}
            </strong>
        </div>

        <div class="total-row">
            <span>Pajak (10%)</span>

            <strong>
                Rp {{ number_format($pesanan->pajak, 0, ',', '.') }}
            </strong>
        </div>

        <div class="total-row grand-total">
            <span>TOTAL</span>

            <span>
                Rp {{ number_format($pesanan->total, 0, ',', '.') }}
            </span>
        </div>

    </div>


    <div class="footer">
        <p>Terima kasih atas kunjungan Anda.</p>
        <p>Selamat menikmati pesanan Anda!</p>
    </div>

</div>


<div class="tombol">

    <button class="btn-print" onclick="window.print()">
        Cetak Struk
    </button>

    <a href="{{ route('pesanan.index') }}" class="btn-kembali">
        Kembali
    </a>

</div>

</body>
</html>
