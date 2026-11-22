<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table = 'bahans';
    protected $primaryKey = 'id_bahan';

    protected $fillable = [
        'kode_bahan',
        'nama_bahan',
        'kode_supplier',
        'satuan_dasar',
        'stok',
        'stok_minimum',
        'harga_terakhir',
        'tanggal_harga_terakhir',
        'status',
    ];
}
