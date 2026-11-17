<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'nama_pelanggan',
        'nomor_meja',
        'status',
        'metode_pembayaran',
        'subtotal',
        'biaya_layanan',
        'pajak',
        'total',
        'tanggal_pesanan',
    ];

    public function detailPesanans()
    {
        return $this->hasMany(
            DetailPesanan::class,
            'id_pesanan',
            'id_pesanan'
        );
    }
    //
}