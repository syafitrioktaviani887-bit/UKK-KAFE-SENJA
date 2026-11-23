<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthPelangganController extends Controller
{
    // REGISTRASI PELANGGAN
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,20}$/', 'unique:pelanggans,no_hp'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $pelanggan = Pelanggan::create([
            'nama_pelanggan' => $data['nama_pelanggan'],
            'no_hp' => $data['no_hp'],
            'password' => $data['password'],
            'harus_ganti_password' => false,
        ]);

        $token = $pelanggan->createToken('apk-pelanggan')->plainTextToken;

        return response()->json([
            'message' => 'Registrasi berhasil.',
            'pelanggan' => $pelanggan,
            'token' => $token,
        ], 201);
    }

    // LOGIN PELANGGAN
    public function login(Request $request)
    {
        $data = $request->validate([
            'no_hp' => ['required', 'regex:/^[0-9]{10,20}$/'],
            'password' => ['required', 'string'],
        ]);

        $pelanggan = Pelanggan::where('no_hp', $data['no_hp'])->first();

        if (!$pelanggan || !Hash::check($data['password'], $pelanggan->password)) {
            return response()->json([
                'message' => 'Nomor HP atau password salah.',
            ], 401);
        }

        $token = $pelanggan->createToken('apk-pelanggan')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil.',
            'pelanggan' => $pelanggan,
            'harus_ganti_password' => $pelanggan->harus_ganti_password,
            'token' => $token,
        ]);
    }

    // LOGOUT PELANGGAN
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    // GANTI PASSWORD PELANGGAN
    public function requestResetPassword(Request $request)
    {
        $data = $request->validate([
            'no_hp' => ['required', 'regex:/^[0-9]{10,20}$/'],
        ]);

        $pelanggan = Pelanggan::where('no_hp', $data['no_hp'])->first();

        if (!$pelanggan) {
            return response()->json([
                'message' => 'Nomor HP tidak ditemukan.',
            ], 404);
        }

        $sudahMeminta = DB::table('permintaan_reset_password')
            ->where('no_hp', $data['no_hp'])
            ->where('status', 'Menunggu')
            ->exists();

        if ($sudahMeminta) {
            return response()->json([
                'message' => 'Permintaan reset password kamu sedang diproses kasir.',
            ]);
        }

        DB::table('permintaan_reset_password')->insert([
            'no_hp' => $data['no_hp'],
            'status' => 'Menunggu',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'message' => 'Permintaan reset password berhasil dikirim. Silakan hubungi kasir untuk informasi selanjutnya.',
        ]);
    }
}
