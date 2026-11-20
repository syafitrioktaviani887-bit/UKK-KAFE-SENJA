<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Menu;
use App\Models\Resep;

class MenuController extends Controller
{
    // MENAMPILKAN SELURUH DATA MENU MANAGER DAN MENGHITUNG HPP
    public function index()
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $menus = Menu::orderBy('nama_menu', 'asc')->get();

        foreach ($menus as $menu) {
            $resep = Resep::with('bahan')
                ->where('id_menu', $menu->id_menu)
                ->get();

            $hpp = 0;
            $hargaLengkap = $resep->isNotEmpty();

            foreach ($resep as $item) {
                if (!$item->bahan || $item->bahan->harga_terakhir === null) {
                    $hargaLengkap = false;
                    continue;
                }

                $hpp += $item->jumlah_per_porsi
                    * $item->bahan->harga_terakhir;
            }

            $menu->hpp = $hargaLengkap ? $hpp : null;

            if ($hargaLengkap) {
                $menu->keuntungan = $menu->harga - $hpp;

                $menu->margin = $menu->harga > 0
                    ? ($menu->keuntungan / $menu->harga) * 100
                    : 0;
            } else {
                $menu->keuntungan = null;
                $menu->margin = null;
            }
        }

        return view('manager.menu.index', compact('menus'));
    }

    // MENAMPILKAN DAFTAR MENU UNTUK KASIR
    public function kasirIndex()
    {
        abort_unless(auth()->user()->role === 'kasir', 403);

        $menus = Menu::orderBy('nama_menu', 'asc')->get();

        return view('kasir.menu.index', compact('menus'));
    }

    // IMPORT DATA MENU DARI CSV UKK
    public function importMenu(Request $request)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $handle = fopen($request->file('file_csv')->getRealPath(), 'r');

        if (!$handle) {
            return redirect()
                ->route('manager.menu.index')
                ->with('error', 'File CSV tidak dapat dibaca.');
        }

        $header = fgetcsv($handle, 0, ',');

        if (!$header) {
            fclose($handle);

            return redirect()
                ->route('manager.menu.index')
                ->with('error', 'File CSV kosong.');
        }

        // Membersihkan nama kolom dan BOM jika ada
        $header = array_map(function ($kolom) {
            return strtolower(trim(str_replace("\xEF\xBB\xBF", '', $kolom)));
        }, $header);

        $headerWajib = [
            'kode',
            'nama_menu',
            'kategori',
            'harga_jual',
        ];

        if ($header !== $headerWajib) {
            fclose($handle);

            return redirect()
                ->route('manager.menu.index')
                ->with('error', 'Format kolom CSV tidak sesuai. Gunakan file menu.csv dari UKK.');
        }

        $berhasil = 0;
        $dilewati = 0;
        $detail = [];

        while (($row = fgetcsv($handle, 0, ',')) !== false) {

            // Lewati baris kosong
            if (count($row) === 1 && trim($row[0]) === '') {
                continue;
            }

            if (count($row) !== count($header)) {
                $dilewati++;
                $detail[] = 'Baris dilewati karena jumlah kolom tidak sesuai.';
                continue;
            }

            $dataCsv = array_combine($header, $row);

            $kode = trim($dataCsv['kode']);
            $nama = trim($dataCsv['nama_menu']);
            $kategori = trim($dataCsv['kategori']);
            $harga = trim($dataCsv['harga_jual']);

            // Periksa kelengkapan data
            if (
                $kode === '' ||
                $nama === '' ||
                $kategori === '' ||
                !is_numeric($harga) ||
                $harga < 0
            ) {
                $dilewati++;
                $detail[] = "Data menu {$nama} dilewati karena datanya tidak valid.";
                continue;
            }

            // Periksa apakah kode atau nama menu sudah ada
            $sudahAda = Menu::where('kode_menu', $kode)
                ->orWhere('nama_menu', $nama)
                ->exists();

            if ($sudahAda) {
                $dilewati++;
                $detail[] = "Menu {$nama} dilewati karena sudah ada.";
                continue;
            }

            // Simpan menu dari CSV
            Menu::create([
                'kode_menu' => $kode,
                'nama_menu' => $nama,
                'kategori' => $kategori,
                'deskripsi' => null,
                'harga' => $harga,
                'status_aktif' => true,
            ]);

            $berhasil++;
            $detail[] = "Menu {$nama} berhasil diimpor.";
        }

        fclose($handle);

        return redirect()
            ->route('manager.menu.index')
            ->with('hasil_import_menu', [
                'berhasil' => $berhasil,
                'dilewati' => $dilewati,
                'detail' => $detail,
            ]);
    }

    // MENAMBAHKAN MENU
    public function store(Request $request)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $data = $request->validate([
            'kode_menu' => 'sometimes|nullable|string|max:255|unique:menus,kode_menu',
            'nama_menu' => 'required|string|max:255|unique:menus,nama_menu',
            'kategori' => 'sometimes|nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'status_aktif' => 'required|boolean',
        ]);

        Menu::create($data);

        return redirect()
            ->route('manager.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // MEMPERBARUI MENU
    public function update(Request $request, $id_menu)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $menu = Menu::findOrFail($id_menu);

        $data = $request->validate([
            'kode_menu' => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                Rule::unique('menus', 'kode_menu')
                    ->ignore($menu->id_menu, 'id_menu'),
            ],
            'nama_menu' => [
                'required',
                'string',
                'max:255',
                Rule::unique('menus', 'nama_menu')
                    ->ignore($menu->id_menu, 'id_menu'),
            ],
            'kategori' => 'sometimes|nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'harga' => 'required|numeric|min:0',
            'status_aktif' => 'required|boolean',
        ]);

        $menu->update($data);

        return redirect()
            ->route('manager.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    // MENGHAPUS MENU
    public function destroy($id_menu)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $menu = Menu::findOrFail($id_menu);
        $menu->delete();

        return redirect()
            ->route('manager.menu.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
