<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    // Menampilkan daftar pelanggan
    public function index()
    {
        abort_unless(auth()->user()->role === 'kasir', 403);

        $pelanggans = Pelanggan::orderBy('created_at', 'desc')->get();

        return view('kasir.pelanggan.index', compact('pelanggans'));
    }

    // Menampilkan halaman reset password pelanggan
    public function resetPasswordIndex()
    {
        abort_unless(auth()->user()->role === 'kasir', 403);

        $pelanggans = Pelanggan::orderBy('nama_pelanggan', 'asc')->get();

        $permintaanReset = DB::table('permintaan_reset_password')
    ->join(
        'pelanggans',
        'permintaan_reset_password.no_hp',
        '=',
        'pelanggans.no_hp'
    )
    ->select(
        'permintaan_reset_password.*',
        'pelanggans.id_pelanggan',
        'pelanggans.nama_pelanggan'
    )
    ->where('permintaan_reset_password.status', 'Menunggu')
    ->orderBy('permintaan_reset_password.created_at', 'desc')
    ->get();

        return view('kasir.pelanggan.reset-password', compact(
            'pelanggans',
            'permintaanReset'
        ));
    }

    // Memproses reset password pelanggan
    public function resetPassword($id_pelanggan)
    {
        abort_unless(auth()->user()->role === 'kasir', 403);

        $pelanggan = Pelanggan::findOrFail($id_pelanggan);

        $passwordSementara = Str::random(10);

        $pelanggan->password = $passwordSementara;
        $pelanggan->harus_ganti_password = true;
        $pelanggan->save();

        // Menyelesaikan permintaan reset pelanggan
        DB::table('permintaan_reset_password')
            ->where('no_hp', $pelanggan->no_hp)
            ->where('status', 'Menunggu')
            ->update([
                'status' => 'Selesai',
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('kasir.pelanggan.reset')
            ->with('password_sementara', $passwordSementara)
            ->with('nama_pelanggan', $pelanggan->nama_pelanggan);
    }
}
