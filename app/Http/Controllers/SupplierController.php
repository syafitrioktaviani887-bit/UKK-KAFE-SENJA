<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use App\Models\Bahan;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    protected $supplierService;

    public function __construct(SupplierService $supplierService)
    {
        $this->supplierService = $supplierService;
    }

    public function ambilHarga()
    {
        abort_unless(auth()->user()->role === 'manager', 403);

        $hasil = $this->supplierService->ambilHarga();

        if (!$hasil['success']) {
            return redirect()
                ->route('manager.bahan.index')
                ->with('supplier', $hasil);
        }

        $tanggal = $hasil['diperbarui'] ?? now()->toDateString();

        $jumlahBaru = 0;
        $jumlahDiperbarui = 0;
        $jumlahDilewati = 0;

        DB::transaction(function () use (
            $hasil,
            $tanggal,
            &$jumlahBaru,
            &$jumlahDiperbarui,
            &$jumlahDilewati
        ) {
            foreach ($hasil['data'] as $item) {

                // Memastikan data API lengkap
                if (
                    empty($item['kode']) ||
                    empty($item['nama']) ||
                    empty($item['satuan_dasar']) ||
                    !isset($item['harga_per_satuan']) ||
                    !is_numeric($item['harga_per_satuan'])
                ) {
                    $jumlahDilewati++;
                    continue;
                }

                $kode = trim($item['kode']);
                $nama = trim($item['nama']);
                $satuan = strtolower(trim($item['satuan_dasar']));

                // Memastikan satuan sesuai database
                if (!in_array($satuan, ['ml', 'g', 'pcs'])) {
                    $jumlahDilewati++;
                    continue;
                }

                // Cari berdasarkan kode supplier
                $bahan = Bahan::where('kode_supplier', $kode)
                    ->first();

                // Jika belum ditemukan, cari bahan lama
                // dengan nama dan satuan yang sama tetapi
                // belum mempunyai kode supplier.
                if (!$bahan) {
                    $bahan = Bahan::whereNull('kode_supplier')
                        ->where('nama_bahan', $nama)
                        ->where('satuan_dasar', $satuan)
                        ->first();
                }

                $dataBaru = !$bahan;

                if (!$bahan) {
                    $bahan = new Bahan();

                    // Stok awal bahan baru
                    $bahan->stok = 0;
                    $bahan->stok_minimum = 0;
                }

                // Data dari Supplier API
                $bahan->kode_supplier = $kode;
                $bahan->nama_bahan = $nama;
                $bahan->satuan_dasar = $satuan;
                $bahan->harga_terakhir = $item['harga_per_satuan'];
                $bahan->tanggal_harga_terakhir = $tanggal;

                $bahan->save();

                if ($dataBaru) {
                    $jumlahBaru++;
                } else {
                    $jumlahDiperbarui++;
                }
            }
        });

        return redirect()
            ->route('manager.bahan.index')
            ->with('supplier', [
                'success' => true,
                'message' => 'Sinkronisasi Supplier API berhasil.',
                'baru' => $jumlahBaru,
                'diperbarui' => $jumlahDiperbarui,
                'dilewati' => $jumlahDilewati,
            ]);
    }
}
