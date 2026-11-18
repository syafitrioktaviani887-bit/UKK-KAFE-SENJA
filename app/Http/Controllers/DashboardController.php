<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pesanan;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $totalBahan = Bahan::count();

        $totalMenu = Menu::count();

        $pesananHariIni = Pesanan::whereDate(
            'created_at',
            now()->toDateString()
        )->count();

        $stokMenipis = Bahan::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->get();

        $jumlahStokMenipis = $stokMenipis->count();

        return view('manager.dashboard', compact(
            'totalBahan',
            'totalMenu',
            'pesananHariIni',
            'jumlahStokMenipis',
            'stokMenipis'
        ));
    }
}
