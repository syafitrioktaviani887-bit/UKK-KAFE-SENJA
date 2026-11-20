<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Support\Str;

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

        return view('kasir.pelanggan.reset-password', compact('pelanggans'));
    }

    // Memproses reset password pelanggan
    public function resetPassword($id_pelanggan)
    {
        abort_unless(auth()->user()->role === 'kasir', 403);

        $pelanggan = Pelanggan::findOrFail($id_pelanggan);

        // Membuat password sementara
        $passwordSementara = Str::random(10);

        // Menyimpan password dan mewajibkan pelanggan menggantinya
        $pelanggan->password = $passwordSementara;
        $pelanggan->harus_ganti_password = true;
        $pelanggan->save();

        // Menampilkan password sementara hanya pada sesi ini
        return redirect()
            ->route('kasir.pelanggan.reset')
            ->with('password_sementara', $passwordSementara)
            ->with('nama_pelanggan', $pelanggan->nama_pelanggan);
    }
}
