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
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->string('nama_pelanggan')->nullable();
            $table->unsignedTinyInteger('nomor_meja')->nullable();
           
            $table->enum('status', [
                'Baru',
                'Diproses',
                'Selesai',
                'Dibatalkan'
            ])->default('Baru');

            $table->enum('metode_pembayaran', [
                'Tunai',
                'QRIS'
            ]);

            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('biaya_layanan', 12, 2)->default(0);
            $table->decimal('pajak', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);

            $table->dateTime('tanggal_pesanan')->useCurrent();
            $table->timestamps();
        });

        Schema::create('detail_pesanans', function (Blueprint $table) {
            $table->id('id_detail_pesanan');

            $table->unsignedBigInteger('id_pesanan');
            $table->unsignedBigInteger('id_menu')->nullable();

            $table->string('nama_menu');
            $table->decimal('harga_menu', 12, 2);
            $table->integer('jumlah');
            $table->decimal('subtotal', 12, 2);

            $table->timestamps();
            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanans')
                ->cascadeOnDelete();

            $table->foreign('id_menu')
                ->references('id_menu')
                ->on('menus')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pesanans');
        Schema::dropIfExists('pesanans');
    }
};
