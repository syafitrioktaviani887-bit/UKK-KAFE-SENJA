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
    // MENAMPILKAN DAFTAR PESANAN
    public function index()
    {
        abort_unless(
            in_array(auth()->user()->role, ['manager', 'kasir']),
            403
        );

        $pesanans = Pesanan::with('detailPesanans')
            ->orderBy('tanggal_pesanan', 'desc')
            ->get();

        // Menu aktif hanya dikirim untuk Kasir
        $menus = auth()->user()->role === 'kasir'
            ? Menu::with('reseps.bahan')
                ->where('status_aktif', true)
                ->orderBy('nama_menu')
                ->get()
                ->map(function ($menu) {

                    $menu->stok_tersedia = $menu->reseps->isNotEmpty();

                    foreach ($menu->reseps as $itemResep) {
                        $bahan = $itemResep->bahan;

                        if (
                            !$bahan ||
                            $bahan->stok < $itemResep->jumlah_per_porsi
                        ) {
                            $menu->stok_tersedia = false;
                            break;
                        }
                    }

                    return $menu;
                })
            : collect();

        return view('pesanan.index', compact('pesanans', 'menus'));
    }


    // MENAMPILKAN STRUK PESANAN
    public function lihatStruk($id_pesanan)
    {
        abort_unless(
            in_array(auth()->user()->role, ['kasir', 'manager']),
            403
        );

        $pesanan = Pesanan::with('detailPesanans')
            ->findOrFail($id_pesanan);

        return view('pesanan.struk', compact('pesanan'));
    }


    // MEMBUAT PESANAN HANYA UNTUK KASIR
    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'kasir', 403);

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

                $resep = Resep::where('id_menu', $menu->id_menu)->get();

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

                foreach ($resep as $itemResep) {
                    $idBahan = $itemResep->id_bahan;
                    $kebutuhan = $itemResep->jumlah_per_porsi * $jumlah;

                    if (!isset($kebutuhanBahan[$idBahan])) {
                        $kebutuhanBahan[$idBahan] = 0;
                    }

                    $kebutuhanBahan[$idBahan] += $kebutuhan;
                }
            }

            ksort($kebutuhanBahan);

            $bahans = Bahan::whereIn('id_bahan', array_keys($kebutuhanBahan))
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            // MEMERIKSA SELURUH STOK BAHAN
            $stokKurang = [];

            foreach ($kebutuhanBahan as $idBahan => $kebutuhan) {
                $bahan = $bahans->get($idBahan);

                if (!$bahan) {
                    $stokKurang[] = 'Data bahan dengan ID ' . $idBahan . ' tidak ditemukan.';
                    continue;
                }

                if ($bahan->stok < $kebutuhan) {
                    $stokKurang[] = 'Stok ' . $bahan->nama_bahan
                        . ' tidak mencukupi. Dibutuhkan '
                        . $kebutuhan . ' ' . $bahan->satuan_dasar
                        . ', tersedia ' . $bahan->stok . ' '
                        . $bahan->satuan_dasar . '.';
                }
            }

            if (!empty($stokKurang)) {
                throw ValidationException::withMessages([
                    'stok' => implode(' | ', $stokKurang),
                ]);
            }

            // PERHITUNGAN PEMBAYARAN
            $biayaLayanan = $subtotal * 0.05;
            $pajak = ($subtotal + $biayaLayanan) * 0.10;
            $total = $subtotal + $biayaLayanan + $pajak;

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

            // MENYIMPAN DETAIL PESANAN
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

            // MENGURANGI STOK BAHAN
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


    // MENGUBAH STATUS PESANAN
    public function updateStatus(Request $request, $id_pesanan)
    {
        abort_unless(auth()->user()->role === 'kasir', 403);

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


    // MEMBATALKAN PESANAN DAN MENGEMBALIKAN STOK
    public function batal($id_pesanan)
    {
        abort_unless(auth()->user()->role === 'kasir', 403);

        DB::transaction(function () use ($id_pesanan) {

            $pesanan = Pesanan::where('id_pesanan', $id_pesanan)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status != 'Baru') {
                throw ValidationException::withMessages([
                    'pesanan' => 'Pesanan hanya bisa dibatalkan saat status Baru.',
                ]);
            }

            $pesanan->load('detailPesanans');
            $kebutuhanBahan = [];

            foreach ($pesanan->detailPesanans as $detail) {
                $reseps = Resep::where('id_menu', $detail->id_menu)->get();

                foreach ($reseps as $resep) {
                    $idBahan = $resep->id_bahan;
                    $jumlah = $resep->jumlah_per_porsi * $detail->jumlah;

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

            ksort($kebutuhanBahan);

            $bahans = Bahan::whereIn('id_bahan', array_keys($kebutuhanBahan))
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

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

            $pesanan->status = 'Dibatalkan';
            $pesanan->save();
        });

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibatalkan dan stok bahan dikembalikan.');
    }
}
