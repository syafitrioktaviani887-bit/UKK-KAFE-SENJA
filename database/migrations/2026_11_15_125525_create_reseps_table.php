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
        Schema::create('reseps', function (Blueprint $table) {
            $table->id('id_resep');
            $table->unsignedBigInteger('id_menu');
            $table->unsignedBigInteger('id_bahan');
            $table->decimal('jumlah_per_porsi', 12, 2);
            $table->timestamps();
            $table->foreign('id_menu')->references('id_menu')->on('menus')->cascadeOnDelete();
            $table->foreign('id_bahan')->references('id_bahan')->on('bahans')->cascadeOnDelete();
            $table->unique(['id_menu', 'id_bahan']);


        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reseps');
    }
};
