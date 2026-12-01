<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_user');
            $table->date('tanggal_pesan');
            $table->string('alamat_kirim');
            $table->integer('total_harga')->default(0);
            $table->string('status_pesanan')->default('Menunggu Pembayaran');
            $table->timestamps();

            $table->foreign('id_user')
                ->references('id_user')->on('users')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
