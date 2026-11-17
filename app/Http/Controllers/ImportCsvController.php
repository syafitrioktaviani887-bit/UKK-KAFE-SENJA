<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Bahan;
use Throwable;

class ImportCsvController extends Controller
{
    // Import data bahan dari CSV UKK
    public function importBahan(Request $request)
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $request->validate([
            'file_csv' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file_csv');
        $handle = fopen($file->getRealPath(), 'r');

        if (!$handle) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        $header = fgetcsv($handle);

        if (!$header) {
            fclose($handle);

            return back()->with('error', 'File CSV kosong.');
        }

        // Membersihkan BOM dan spasi pada header
        $header = array_map(function ($item) {
            return trim(preg_replace('/^\xEF\xBB\xBF/', '', $item));
        }, $header);

        $headerWajib = [
            'kode',
            'nama_bahan',
            'stok_awal',
            'satuan',
            'harga_per_satuan',
        ];

        if ($header !== $headerWajib) {
            fclose($handle);

            return back()->with(
                'error',
                'Format CSV tidak sesuai. Gunakan file bahan.csv dari UKK.'
            );
        }

        $berhasil = 0;
        $dilewati = 0;
        $daftarDilewati = [];
        $nomorBaris = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $nomorBaris++;

            if (count($row) !== count($header)) {
                $dilewati++;
                $daftarDilewati[] = "Baris {$nomorBaris}: jumlah kolom tidak sesuai.";
                continue;
            }

            $data = array_combine($header, array_map('trim', $row));

            $kode = $data['kode'];
            $nama = $data['nama_bahan'];
            $stok = $data['stok_awal'];
            $satuan = strtolower($data['satuan']);
            $harga = $data['harga_per_satuan'];

            // Validasi data wajib
            if (
                $kode === '' ||
                $nama === '' ||
                !is_numeric($stok) ||
                !is_numeric($harga) ||
                (float) $stok < 0 ||
                (float) $harga < 0
            ) {
                $dilewati++;
                $daftarDilewati[] = "Baris {$nomorBaris}: data kosong atau tidak valid.";
                continue;
            }

            // Konversi satuan ke satuan dasar
            $faktor = 1;
            $satuanDasar = $satuan;

            if ($satuan === 'kg') {
                $faktor = 1000;
                $satuanDasar = 'g';
            } elseif ($satuan === 'liter' || $satuan === 'l') {
                $faktor = 1000;
                $satuanDasar = 'ml';
            } elseif (!in_array($satuan, ['g', 'ml', 'pcs'])) {
                $dilewati++;
                $daftarDilewati[] = "Baris {$nomorBaris}: satuan {$satuan} tidak dikenali.";
                continue;
            }

            // Cek kode dan nama agar tidak terjadi duplikasi
            $sudahAda = Bahan::where('kode_supplier', $kode)
                ->orWhereRaw('LOWER(nama_bahan) = ?', [mb_strtolower($nama)])
                ->exists();

            if ($sudahAda) {
                $dilewati++;
                $daftarDilewati[] = "Baris {$nomorBaris}: {$nama} sudah ada di Data Bahan.";
                continue;
            }

            try {
                Bahan::create([
                    'kode_supplier' => $kode,
                    'nama_bahan' => $nama,
                    'satuan_dasar' => $satuanDasar,
                    'stok' => (float) $stok * $faktor,
                    'stok_minimum' => 0,
                    'harga_terakhir' => round((float) $harga / $faktor, 2),
                    'tanggal_harga_terakhir' => now()->toDateString(),
                    'status' => true,
                ]);

                $berhasil++;
            } catch (Throwable $e) {
                $dilewati++;
                $daftarDilewati[] = "Baris {$nomorBaris}: gagal disimpan.";
            }
        }

        fclose($handle);

        return redirect()
            ->route('manager.bahan.index')
            ->with('hasil_import', [
                'berhasil' => $berhasil,
                'dilewati' => $dilewati,
                'detail' => $daftarDilewati,
            ]);
    }
}
