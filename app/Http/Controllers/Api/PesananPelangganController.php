<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Resep;
use App\Models\Bahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananPelangganController extends Controller
{
    // Membuat pesanan pelanggan
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'integer', 'min:1', 'max:10'],
            'metode_pembayaran' => ['required', 'in:Tunai,QRIS'],
            'menu' => ['required', 'array', 'min:1'],
            'menu.*.id_menu' => ['required', 'integer', 'exists:menus,id_menu'],
            'menu.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $pelanggan = $request->user();

        $pesanan = DB::transaction(function () use ($data, $pelanggan) {

            $pesananAktif = Pesanan::where(
                'id_pelanggan',
                $pelanggan->id_pelanggan
            )
                ->where('status', 'Baru')
                ->lockForUpdate()
                ->exists();

            if ($pesananAktif) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Kamu masih memiliki pesanan berstatus Baru.',
                ]);
            }

            $subtotal = 0;
            $daftarMenu = [];
            $kebutuhanBahan = [];

            foreach ($data['menu'] as $item) {
                $menu = Menu::where('id_menu', $item['id_menu'])
                    ->where('status_aktif', true)
                    ->first();

                if (!$menu) {
                    throw ValidationException::withMessages([
                        'menu' => 'Menu tidak ditemukan atau sedang tidak aktif.',
                    ]);
                }

                $jumlah = (int) $item['jumlah'];

                $reseps = Resep::where('id_menu', $menu->id_menu)->get();

                if ($reseps->isEmpty()) {
                    throw ValidationException::withMessages([
                        'menu' => 'Resep menu ' . $menu->nama_menu . ' belum tersedia.',
                    ]);
                }

                $totalItem = $menu->harga * $jumlah;
                $subtotal += $totalItem;

                $daftarMenu[] = [
                    'menu' => $menu,
                    'jumlah' => $jumlah,
                    'subtotal' => $totalItem,
                ];

                foreach ($reseps as $resep) {
                    $idBahan = $resep->id_bahan;
                    $kebutuhan = $resep->jumlah_per_porsi * $jumlah;

                    $kebutuhanBahan[$idBahan] =
                        ($kebutuhanBahan[$idBahan] ?? 0) + $kebutuhan;
                }
            }

            ksort($kebutuhanBahan);

            $bahans = Bahan::whereIn(
                'id_bahan',
                array_keys($kebutuhanBahan)
            )
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            foreach ($kebutuhanBahan as $idBahan => $kebutuhan) {
                $bahan = $bahans->get($idBahan);

                if (!$bahan) {
                    throw ValidationException::withMessages([
                        'stok' => 'Data bahan tidak ditemukan.',
                    ]);
                }

                if ($bahan->stok < $kebutuhan) {
                    throw ValidationException::withMessages([
                        'stok' => 'Stok ' . $bahan->nama_bahan
                            . ' tidak mencukupi. Tersedia '
                            . $bahan->stok . ' '
                            . $bahan->satuan_dasar . '.',
                    ]);
                }
            }

            $biayaLayanan = $subtotal * 0.05;
            $pajak = ($subtotal + $biayaLayanan) * 0.10;
            $total = $subtotal + $biayaLayanan + $pajak;

            $pesanan = Pesanan::create([
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'nama_pelanggan' => $pelanggan->nama_pelanggan,
                'nomor_meja' => $data['nomor_meja'],
                'status' => 'Baru',
                'metode_pembayaran' => $data['metode_pembayaran'],
                'subtotal' => $subtotal,
                'biaya_layanan' => $biayaLayanan,
                'pajak' => $pajak,
                'total' => $total,
                'tanggal_pesanan' => now(),
            ]);

            foreach ($daftarMenu as $item) {
                DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_menu' => $item['menu']->id_menu,
                    'nama_menu' => $item['menu']->nama_menu,
                    'harga_menu' => $item['menu']->harga,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            foreach ($kebutuhanBahan as $idBahan => $kebutuhan) {
                $bahan = $bahans->get($idBahan);
                $bahan->stok -= $kebutuhan;
                $bahan->save();
            }

            return $pesanan->load('detailPesanans');
        });

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'data' => $pesanan,
        ], 201);
    }

    // Mengambil riwayat pesanan pelanggan
    public function index(Request $request)
    {
        $pelanggan = $request->user();

        $pesanan = Pesanan::with('detailPesanans')
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('tanggal_pesanan')
            ->get();

        return response()->json([
            'message' => 'Riwayat pesanan berhasil diambil.',
            'data' => $pesanan
        ]);
    }
}
