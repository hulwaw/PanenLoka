<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_pesanan');
            $table->unsignedInteger('id_paket');
            $table->integer('jumlah_porsi')->default(1);
            $table->integer('subtotal')->default(0);
            $table->timestamps();

            $table->foreign('id_pesanan')
                ->references('id_pesanan')->on('pesanan')
                ->cascadeOnDelete();

            $table->foreign('id_paket')
                ->references('id_paket')->on('paket_menu')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
