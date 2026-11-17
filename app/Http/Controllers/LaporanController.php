<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // FILTER TANGGAL
        $tanggalAwal = $request->tanggal_awal
            ?? date('Y-m-01');

        $tanggalAkhir = $request->tanggal_akhir
            ?? date('Y-m-d');

        
        
            //LAPORAN PENJUALAN

        $pesanans = Pesanan::where('status', 'Selesai')
            ->whereDate('tanggal_pesanan', '>=', $tanggalAwal)
            ->whereDate('tanggal_pesanan', '<=', $tanggalAkhir)
            ->orderBy('tanggal_pesanan', 'desc')
            ->get();

        $totalPesanan = $pesanans->count();

        $totalPendapatan = $pesanans->sum('total');

        $penjualanHarian = $pesanans
            ->groupBy(function ($pesanan) {
                return date(
                    'Y-m-d',
                    strtotime($pesanan->tanggal_pesanan)
                );
            })
            ->map(function ($items, $tanggal) {
                return [
                    'tanggal' => $tanggal,
                    'jumlah_pesanan' => $items->count(),
                    'pendapatan' => $items->sum('total'),
                ];
            });

        

        //LAPORAN STOK BAHAN
        

        $bahans = Bahan::orderBy('nama_bahan')->get();

        $totalBahan = $bahans->count();

        $stokMenipis = $bahans->filter(function ($bahan) {
            return $bahan->stok <= $bahan->stok_minimum;
        })->count();


        //LAPORAN HPP DAN MARGIN

        $menus = Menu::with('reseps.bahan')
            ->orderBy('nama_menu')
            ->get();

        $laporanHpp = $menus->map(function ($menu) {

            $hpp = $menu->reseps->sum(function ($resep) {
                $hargaBahan = $resep->bahan->harga_terakhir ?? 0;

                return $resep->jumlah_per_porsi * $hargaBahan;
            });

            $hargaJual = $menu->harga;

            $keuntungan = $hargaJual - $hpp;

            $margin = $hargaJual > 0
                ? ($keuntungan / $hargaJual) * 100
                : 0;

            return [
                'nama_menu' => $menu->nama_menu,
                'hpp' => $hpp,
                'harga_jual' => $hargaJual,
                'keuntungan' => $keuntungan,
                'margin' => $margin,
            ];
        });

        return view('manager.laporan.index', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'pesanans',
            'totalPesanan',
            'totalPendapatan',
            'penjualanHarian',
            'bahans',
            'totalBahan',
            'stokMenipis',
            'laporanHpp'
        ));
    }
}
