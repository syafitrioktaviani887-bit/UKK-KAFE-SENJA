<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;

class MenuPelangganController extends Controller
{
    public function index(): JsonResponse
    {
        $menus = Menu::where('status_aktif', true)
            ->orderBy('nama_menu', 'asc')
            ->get([
                'id_menu',
                'kode_menu',
                'nama_menu',
                'kategori',
                'deskripsi',
                'harga',
            ]);

        return response()->json([
            'message' => 'Daftar menu berhasil diambil.',
            'data' => $menus,
        ]);
    }
}