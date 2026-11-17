<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resep;
use App\Models\Menu;
use App\Models\Bahan;

class ResepController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->role === 'manager', 403);
        $reseps = Resep::with(['menu', 'bahan'])->get();
        $menus = Menu::all();
        $bahans = Bahan::all();
        return view('manager.resep.index', compact('reseps', 'menus', 'bahans'));
    }

    public function store(Request $request) {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'id_menu' => 'required|exists:menus,id_menu',
            'id_bahan' => 'required|exists:bahans,id_bahan',
            'jumlah_per_porsi' => 'required|numeric|min:0',
        ]);

        Resep::create($request->only(['id_menu', 'id_bahan', 'jumlah_per_porsi']));

        return redirect()->route('manager.resep.index')->with('success', 'Resep berhasil ditambahkan.');
    }

    public function update(Request $request, $id_resep) {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $resep = Resep::findOrFail($id_resep);

        $request->validate([
            'id_menu' => 'required|exists:menus,id_menu',
            'id_bahan' => 'required|exists:bahans,id_bahan',
            'jumlah_per_porsi' => 'required|numeric|min:0',
        ]);

        $resep = Resep::findOrFail($id_resep);
        $resep->update($request->only(['id_menu', 'id_bahan', 'jumlah_per_porsi']));

        return redirect()->route('manager.resep.index')->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy($id_resep) {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $resep = Resep::findOrFail($id_resep);
        $resep->delete();

        return redirect()->route('manager.resep.index')->with('success', 'Resep berhasil dihapus.');
    }
    //
}
