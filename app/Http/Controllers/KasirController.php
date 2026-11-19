<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;

class KasirController extends Controller
{
    public function index()
    {
        // Mengambil tanggal hari ini
        $hariIni = now()->toDateString();

        // Total pesanan hari ini
        $totalPesanan = Pesanan::whereDate(
            'tanggal_pesanan',
            $hariIni
        )->count();

        // Jumlah pesanan dengan status Baru
        $pesananBaru = Pesanan::whereDate(
            'tanggal_pesanan',
            $hariIni
        )->where('status', 'Baru')->count();

        // Jumlah pesanan yang sedang diproses
        $pesananDiproses = Pesanan::whereDate(
            'tanggal_pesanan',
            $hariIni
        )->where('status', 'Diproses')->count();

        // Jumlah pesanan yang selesai
        $pesananSelesai = Pesanan::whereDate(
            'tanggal_pesanan',
            $hariIni
        )->where('status', 'Selesai')->count();

        // Mengambil 5 pesanan terbaru
        $pesananTerbaru = Pesanan::with('detailPesanans')
            ->orderBy('tanggal_pesanan', 'desc')
            ->limit(5)
            ->get();

        return view('kasir.dashboard', compact(
            'totalPesanan',
            'pesananBaru',
            'pesananDiproses',
            'pesananSelesai',
            'pesananTerbaru'
        ));
    }
}
