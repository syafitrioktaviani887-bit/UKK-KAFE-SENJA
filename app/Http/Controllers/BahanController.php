<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Bahan;

class BahanController extends Controller
{
    // Menampilkan seluruh data bahan
    public function index()
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $bahans = Bahan::orderBy('nama_bahan', 'asc')->get();

        return view('manager.bahan.index', compact('bahans'));
    }

    // Menampilkan halaman edit khusus
    public function edit($id_bahan)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $bahan = Bahan::findOrFail($id_bahan);

        return view('manager.bahan.edit', compact('bahan'));
    }

    // Memperbarui stok dan stok minimum
    public function update(Request $request, $id_bahan)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $request->validate([
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        $bahan = Bahan::findOrFail($id_bahan);

        $bahan->update($request->only([
            'stok',
            'stok_minimum',
        ]));

        return redirect()
            ->route('manager.bahan.index')
            ->with('success', 'Data bahan berhasil diperbarui.');
    }

    // Menghapus bahan
    public function destroy($id_bahan)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $bahan = Bahan::findOrFail($id_bahan);

        // Bahan tidak boleh dihapus jika masih digunakan
        // dalam resep atau riwayat stok masuk.
        $dipakaiResep = DB::table('reseps')
            ->where('id_bahan', $id_bahan)
            ->exists();

        $adaRiwayatStok = DB::table('stok_masuks')
            ->where('id_bahan', $id_bahan)
            ->exists();

        if ($dipakaiResep || $adaRiwayatStok) {
            return redirect()
                ->route('manager.bahan.index')
                ->with('error', 'Bahan tidak dapat dihapus karena masih memiliki resep atau riwayat stok masuk.');
        }

        $bahan->delete();

        return redirect()
            ->route('manager.bahan.index')
            ->with('success', 'Bahan berhasil dihapus.');
    }
}
