<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $request->validate([
            'id_menu' => 'required|exists:menus,id_menu',
            'id_bahan' => 'required|exists:bahans,id_bahan',
            'jumlah_per_porsi' => 'required|numeric|min:0',
        ]);

        Resep::create($request->only([
            'id_menu',
            'id_bahan',
            'jumlah_per_porsi'
        ]));

        return redirect()->route('manager.resep.index')
            ->with('success', 'Resep berhasil ditambahkan.');
    }

    public function update(Request $request, $id_resep)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $request->validate([
            'id_menu' => 'required|exists:menus,id_menu',
            'id_bahan' => 'required|exists:bahans,id_bahan',
            'jumlah_per_porsi' => 'required|numeric|min:0',
        ]);

        $resep = Resep::findOrFail($id_resep);

        $resep->update($request->only([
            'id_menu',
            'id_bahan',
            'jumlah_per_porsi'
        ]));

        return redirect()->route('manager.resep.index')
            ->with('success', 'Resep berhasil diperbarui.');
    }

    public function destroy($id_resep)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $resep = Resep::findOrFail($id_resep);
        $resep->delete();

        return redirect()->route('manager.resep.index')
            ->with('success', 'Resep berhasil dihapus.');
    }

    public function importCsv(Request $request)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        $file = fopen($request->file('file_csv')->getRealPath(), 'r');

        if (!$file) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $header = fgetcsv($file);

        // Menangani BOM pada header CSV
        if ($header) {
            $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);
            $header = array_map(fn($value) => strtolower(trim($value)), $header);
        }

        if ($header !== ['kode_menu', 'nama_bahan', 'takaran', 'satuan']) {
            fclose($file);
            return back()->with('error', 'Format kolom CSV tidak sesuai.');
        }

        $jumlahBerhasil = 0;
        $jumlahDilewati = 0;
        $jumlahDuplikat = 0;

        $perbaikanNama = [
            'biji kopi arabica' => 'biji kopi arabika',
        ];
 
        DB::beginTransaction();

        try {
            while (($row = fgetcsv($file)) !== false) {
                if (count($row) < 4) {
                    $jumlahDilewati++;
                    continue;
                }

                $kodeMenu = trim($row[0]);
                $namaBahan = preg_replace('/\s+/', ' ', trim($row[1]));
                $takaran = trim($row[2]);
                $satuan = strtolower(trim($row[3]));

                if (
                    $kodeMenu === '' ||
                    $namaBahan === '' ||
                    !is_numeric($takaran) ||
                    $takaran <= 0 ||
                    $satuan === ''
                ) {
                    $jumlahDilewati++;
                    continue;
                }

                $menu = Menu::where('kode_menu', $kodeMenu)->first();

                if (!$menu) {
                    $jumlahDilewati++;
                    continue;
                }

                $namaNormal = strtolower($namaBahan);

                if (isset($perbaikanNama[$namaNormal])) {
                    $namaNormal = $perbaikanNama[$namaNormal];
                }

                $bahan = Bahan::whereRaw(
                    'LOWER(TRIM(nama_bahan)) = ?',
                    [$namaNormal]
                )->first();

                if (!$bahan) {
                    $jumlahDilewati++;
                    continue;
                }

                if (strtolower(trim($bahan->satuan_dasar)) !== $satuan) {
                    $jumlahDilewati++;
                    continue;
                }

                $sudahAda = Resep::where('id_menu', $menu->id_menu)
                    ->where('id_bahan', $bahan->id_bahan)
                    ->exists();

                if ($sudahAda) {
                    $jumlahDuplikat++;
                    continue;
                }

                Resep::create([
                    'id_menu' => $menu->id_menu,
                    'id_bahan' => $bahan->id_bahan,
                    'jumlah_per_porsi' => $takaran,
                ]);

                $jumlahBerhasil++;
            }

            fclose($file);
            DB::commit();

            return redirect()->route('manager.resep.index')->with(
                'success',
                "Import selesai. Berhasil: {$jumlahBerhasil}, dilewati: {$jumlahDilewati}, duplikat: {$jumlahDuplikat}."
            );

        } catch (\Throwable $e) {
            fclose($file);
            DB::rollBack();

            return back()->with(
                'error',
                'Import gagal. ' . $e->getMessage()
            );
        }
    }
}
