<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bahans', function (Blueprint $table) {
            $table->id('id_bahan');
            $table->string('nama_bahan')->unique();
            $table->enum('satuan_dasar', ['ml', 'g', 'pcs']);
            $table->decimal('stok', 12, 2)->default(0);
            $table->decimal('stok_minimum', 12,2)->default(0);
            $table->decimal('harga_terakhir', 12, 2)->nullable();
            $table->date('tanggal_harga_terakhir')->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */ 
    public function down(): void
    {
        Schema::dropIfExists('bahans');
    }
};
