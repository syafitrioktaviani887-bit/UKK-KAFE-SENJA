<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bahan;
use Illuminate\Support\Facades\DB;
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
            $item = preg_replace('/^\xEF\xBB\xBF/', '', $item);
            return trim($item);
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
        $diperbarui = 0;
        $dilewati = 0;
        $daftarDilewati = [];
        $nomorBaris = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $nomorBaris++;

            if (count($row) !== count($header)) {
                $dilewati++;
                $daftarDilewati[] =
                    "Baris {$nomorBaris}: jumlah kolom tidak sesuai.";
                continue;
            }

            $data = array_combine($header, array_map('trim', $row));

            $kode = $data['kode'];
            $nama = preg_replace('/\s+/', ' ', $data['nama_bahan']);
            $stok = $data['stok_awal'];
            $satuan = strtolower($data['satuan']);
            $harga = $data['harga_per_satuan'];

            if (
                $kode === '' ||
                $nama === '' ||
                !is_numeric($stok) ||
                !is_numeric($harga) ||
                (float) $stok < 0 ||
                (float) $harga < 0
            ) {
                $dilewati++;
                $daftarDilewati[] =
                    "Baris {$nomorBaris}: data kosong atau tidak valid.";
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
                $daftarDilewati[] =
                    "Baris {$nomorBaris}: satuan {$satuan} tidak dikenali.";
                continue;
            }

            try {
                DB::transaction(function () use (
                    $kode,
                    $nama,
                    $stok,
                    $faktor,
                    $harga,
                    $satuanDasar,
                    &$berhasil,
                    &$diperbarui
                ) {
                    $bahan = Bahan::where('kode_bahan', $kode)
                        ->orWhereRaw(
                            'LOWER(nama_bahan) = ?',
                            [mb_strtolower($nama)]
                        )
                        ->first();

                    $dataBahan = [
                        'kode_bahan' => $kode,
                        'nama_bahan' => $nama,
                        'satuan_dasar' => $satuanDasar,
                        'stok' => (float) $stok * $faktor,
                        'harga_terakhir' => round(
                            (float) $harga / $faktor,
                            2
                        ),
                        'tanggal_harga_terakhir' => now()->toDateString(),
                        'status' => true,
                    ];

                    if ($bahan) {
                        $bahan->update($dataBahan);
                        $diperbarui++;
                    } else {
                        $dataBahan['stok_minimum'] = 0;
                        Bahan::create($dataBahan);
                        $berhasil++;
                    }
                });
            } catch (Throwable $e) {
                $dilewati++;
                $daftarDilewati[] =
                    "Baris {$nomorBaris}: gagal disimpan. Periksa kode dan nama bahan.";
            }
        }

        fclose($handle);

        return redirect()
            ->route('manager.bahan.index')
            ->with('hasil_import', [
                'berhasil' => $berhasil,
                'diperbarui' => $diperbarui,
                'dilewati' => $dilewati,
                'detail' => $daftarDilewati,
            ]);
    }
}
