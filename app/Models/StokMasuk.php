<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $table = 'stok_masuks';
    protected $primaryKey = 'id_stok_masuk';
    protected $fillable = [
        'id_bahan',
        'jumlah_masuk',
        'harga_beli',
        'tanggal_masuk',
    ];

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }

    //
}
