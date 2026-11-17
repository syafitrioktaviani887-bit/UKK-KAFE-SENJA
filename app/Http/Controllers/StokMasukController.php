<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StokMasuk;
use App\Models\Bahan;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403, 'Akses ditolak.');
        }

        $bahans = Bahan::orderBy('nama_bahan')->get();

        $stokMasuks = StokMasuk::with('bahan')
            ->orderBy('tanggal_masuk', 'desc')
            ->get();

        return view('manager.stok_masuk.index', compact(
            'bahans',
            'stokMasuks'
        ));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'id_bahan' => 'required|exists:bahans,id_bahan',
            'jumlah_masuk' => 'required|numeric|min:0.01',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($request) {

            $bahan = Bahan::where(
                'id_bahan',
                $request->id_bahan
            )->lockForUpdate()->firstOrFail();

            StokMasuk::create([
                'id_bahan' => $bahan->id_bahan,
                'jumlah_masuk' => $request->jumlah_masuk,
                'harga_beli' => $request->harga_beli,
                'tanggal_masuk' => $request->tanggal_masuk,
            ]);

            $bahan->stok += $request->jumlah_masuk;
            $bahan->harga_terakhir = $request->harga_beli;
            $bahan->save();
        });

        return redirect()
            ->route('manager.stok_masuk.index')
            ->with('success', 'Stok berhasil ditambahkan.');
    }

     public function update(Request $request, $id_stok_masuk)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'id_bahan' => 'required|exists:bahans,id_bahan',
            'jumlah_masuk' => 'required|numeric|min:0.01',
            'harga_beli' => 'required|numeric|min:0',
            'tanggal_masuk' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $id_stok_masuk) {

            $stokMasuk = StokMasuk::where(
                'id_stok_masuk',
                $id_stok_masuk
            )->lockForUpdate()->firstOrFail();

            $idBahanLama = $stokMasuk->id_bahan;
            $idBahanBaru = $request->id_bahan;

            $ids = array_unique([$idBahanLama, $idBahanBaru]);
            sort($ids);

            $bahans = Bahan::whereIn('id_bahan', $ids)
                ->orderBy('id_bahan')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_bahan');

            $bahanLama = $bahans->get($idBahanLama);
            $bahanBaru = $bahans->get($idBahanBaru);

            if (!$bahanLama || !$bahanBaru) {
                throw new \Exception('Data bahan tidak ditemukan.');
            }

            // Kembalikan jumlah transaksi lama.
            $bahanLama->stok -= $stokMasuk->jumlah_masuk;

            // Kurangi stok harus tetap valid.
            if ($bahanLama->stok < 0) {
                throw new \Exception(
                    'Stok tidak mencukupi untuk mengubah transaksi ini.'
                );
            }

            // Tambahkan jumlah transaksi baru.
            $bahanBaru->stok += $request->jumlah_masuk;

            $bahanLama->save();

            if ($idBahanLama != $idBahanBaru) {
                $bahanBaru->save();
            }

            $stokMasuk->update([
                'id_bahan' => $idBahanBaru,
                'jumlah_masuk' => $request->jumlah_masuk,
                'harga_beli' => $request->harga_beli,
                'tanggal_masuk' => $request->tanggal_masuk,
            ]);
        });

        return redirect()
            ->route('manager.stok_masuk.index')
            ->with('success', 'Data stok masuk berhasil diperbarui.');
    }

    public function destroy($id_stok_masuk)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403, 'Akses ditolak.');
        }

        DB::transaction(function () use ($id_stok_masuk) {

            $stokMasuk = StokMasuk::where(
                'id_stok_masuk',
                $id_stok_masuk
            )->lockForUpdate()->firstOrFail();

            $bahan = Bahan::where(
                'id_bahan',
                $stokMasuk->id_bahan
            )->lockForUpdate()->firstOrFail();

            if ($bahan->stok < $stokMasuk->jumlah_masuk) {
                throw new \Exception(
                    'Stok tidak mencukupi untuk menghapus transaksi ini.'
                );
            }

            // Kurangi kembali stok yang pernah ditambahkan.
            $bahan->stok -= $stokMasuk->jumlah_masuk;
            $bahan->save();

            $stokMasuk->delete();
        });

        return redirect()
            ->route('manager.stok_masuk.index')
            ->with('success', 'Riwayat stok masuk berhasil dihapus.');
    }
    //
}