<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Menu;
use App\Models\Resep;
use App\Models\Bahan;

class PesananController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        abort_unless(
            in_array(auth()->user()->role, ['manager', 'kasir']),
            403
        );

        $pesanans = Pesanan::with('detailPesanans')
            ->orderBy('tanggal_pesanan', 'desc')
            ->get();

        return view('pesanan.index', compact('pesanans'));
    }


    // Menyimpan pesanan baru dan mengurangi stok bahan
    public function store(Request $request)
    {
        abort_unless(
            in_array(auth()->user()->role, ['manager', 'kasir']),
            403
        );

        $request->validate([
            'nama_pelanggan' => 'nullable|string|max:255',
            'nomor_meja' => 'required|integer|min:1|max:10',
            'metode_pembayaran' => 'required|in:Tunai,QRIS',
            'menu' => 'required|array|min:1',
            'menu.*.id_menu' => 'required|exists:menus,id_menu',
            'menu.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {

            $subtotal = 0;
            $daftarMenu = [];
            $kebutuhanBahan = [];

            // Membaca menu dan resep
            foreach ($request->menu as $item) {

                $menu = Menu::where('id_menu', $item['id_menu'])
                    ->where('status_aktif', true)
                    ->first();

                if (!$menu) {
                    throw ValidationException::withMessages([
                        'menu' => 'Menu tidak ditemukan atau sedang tidak aktif.',
                    ]);
                }

                $jumlah = (int) $item['jumlah'];

                $resep = Resep::where('id_menu', $menu->id_menu)
                    ->get();

                if ($resep->isEmpty()) {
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

                // Menghitung kebutuhan seluruh bahan
                foreach ($resep as $itemResep) {

                    $idBahan = $itemResep->id_bahan;

                    $kebutuhan = $itemResep->jumlah_per_porsi
                        * $jumlah;

                    if (!isset($kebutuhanBahan[$idBahan])) {
                        $kebutuhanBahan[$idBahan] = 0;
                    }

                    $kebutuhanBahan[$idBahan] += $kebutuhan;
                }
            }

            // Mengunci dan memeriksa stok bahan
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
                            . ' tidak mencukupi. Dibutuhkan '
                            . $kebutuhan . ' ' . $bahan->satuan_dasar
                            . ', tersedia ' . $bahan->stok . ' '
                            . $bahan->satuan_dasar . '.',
                    ]);
                }
            }

            // Menghitung biaya transaksi
            $biayaLayanan = $subtotal * 0.05;
            $pajak = ($subtotal + $biayaLayanan) * 0.10;
            $total = $subtotal + $biayaLayanan + $pajak;

            // Menyimpan pesanan
            $pesanan = Pesanan::create([
                'nama_pelanggan' => $request->nama_pelanggan,
                'nomor_meja' => $request->nomor_meja,
                'status' => 'Baru',
                'metode_pembayaran' => $request->metode_pembayaran,
                'subtotal' => $subtotal,
                'biaya_layanan' => $biayaLayanan,
                'pajak' => $pajak,
                'total' => $total,
                'tanggal_pesanan' => now(),
            ]);

            // Menyimpan detail pesanan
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

            // Mengurangi stok bahan otomatis
            foreach ($kebutuhanBahan as $idBahan => $kebutuhan) {

                $bahan = $bahans->get($idBahan);

                $bahan->stok -= $kebutuhan;
                $bahan->save();
            }
        });

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat dan stok bahan telah diperbarui.');
    }


    // Mengubah status pesanan
    public function updateStatus(Request $request, $id_pesanan)
    {
        abort_unless(
            in_array(auth()->user()->role, ['manager', 'kasir']),
            403
        );

        $request->validate([
            'status' => 'required|in:Diproses,Selesai',
        ]);

        $pesanan = Pesanan::findOrFail($id_pesanan);

        if (
            ($pesanan->status == 'Baru' && $request->status == 'Diproses') ||
            ($pesanan->status == 'Diproses' && $request->status == 'Selesai')
        ) {
            $pesanan->status = $request->status;
            $pesanan->save();

            return redirect()
                ->route('pesanan.index')
                ->with('success', 'Status pesanan berhasil diperbarui.');
        }

        return redirect()
            ->route('pesanan.index')
            ->withErrors('Perubahan status pesanan tidak diperbolehkan.');
    }


    // Membatalkan pesanan dan mengembalikan stok bahan
    public function batal($id_pesanan)
    {
        abort_unless(
            in_array(auth()->user()->role, ['manager', 'kasir']),
            403
        );

        DB::transaction(function () use ($id_pesanan) {

            $pesanan = Pesanan::where('id_pesanan', $id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            // Pesanan hanya bisa dibatalkan jika statusnya Baru
            if ($pesanan->status != 'Baru') {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan hanya bisa dibatalkan saat status Baru.',
                ]);
            }

            $pesanan->load('detailPesanans');

            $kebutuhanBahan = [];

            // Menghitung kembali bahan yang digunakan
            foreach ($pesanan->detailPesanans as $detail) {

                $reseps = Resep::where('id_menu', $detail->id_menu)
                    ->get();

                foreach ($reseps as $resep) {

                    $idBahan = $resep->id_bahan;

                    $jumlah = $resep->jumlah_per_porsi
                        * $detail->jumlah;

                    if (!isset($kebutuhanBahan[$idBahan])) {
                        $kebutuhanBahan[$idBahan] = 0;
                    }

                    $kebutuhanBahan[$idBahan] += $jumlah;
                }
            }

            if (empty($kebutuhanBahan)) {
                throw ValidationException::withMessages([
                    'pesanan' => 'Resep pesanan tidak ditemukan sehingga stok tidak dapat dikembalikan.',
                ]);
            }

            // Mengunci data bahan
            ksort($kebutuhanBahan);

            $bahans = Bahan::whereIn(
                'id_bahan',
                array_keys($kebutuhanBahan)
            )
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            // Mengembalikan stok bahan
            foreach ($kebutuhanBahan as $idBahan => $jumlah) {

                $bahan = $bahans->get($idBahan);

                if (!$bahan) {
                    throw ValidationException::withMessages([
                        'stok' => 'Bahan untuk pesanan tidak ditemukan.',
                    ]);
                }

                $bahan->stok += $jumlah;
                $bahan->save();
            }

            // Mengubah status menjadi Dibatalkan
            $pesanan->status = 'Dibatalkan';
            $pesanan->save();
        });

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibatalkan dan stok bahan dikembalikan.');
    }
}
