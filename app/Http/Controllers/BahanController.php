<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::orderBy('nama_bahan', 'asc')->get();
        return view('manager.bahan.index', compact('bahans'));
    }
    //

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_bahan' => 'required|string|max:255|unique:bahans,nama_bahan',
            'satuan_dasar' => 'required|in:ml,g,pcs',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'nullable|numeric|min:0',
            'harga_terakhir' => 'nullable|numeric|min:0',
        ]);

        Bahan::create($request->only([
            'nama_bahan',
            'satuan_dasar',
            'stok',
            'stok_minimum',
            'harga_terakhir',
        ]));

        return redirect()->route('manager.bahan.index')->with('success', 'Bahan berhasil ditambahkan.');
    }


    public function update(Request $request, $id_bahan)
    {
        $bahan = Bahan::findOrFail($id_bahan);

        $request->validate([
            'nama_bahan' => 'required|string|max:255|unique:bahans,nama_bahan,' . $bahan->id_bahan . ',id_bahan',
            'satuan_dasar' => 'required|in:ml,g,pcs',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'nullable|numeric|min:0',
            'harga_terakhir' => 'nullable|numeric|min:0',
        ]);

        $bahan->update($request->only([
            'nama_bahan',
            'satuan_dasar',
            'stok',
            'stok_minimum',
            'harga_terakhir',
        ]));

        return redirect()->route('manager.bahan.index')->with('success', 'Bahan berhasil diperbarui.');
    }


    public function destroy($id_bahan)
    {
        $bahan = Bahan::findOrFail($id_bahan);
        $bahan->delete();

        return redirect()->route('manager.bahan.index')->with('success', 'Bahan berhasil dihapus.');
    }
}
