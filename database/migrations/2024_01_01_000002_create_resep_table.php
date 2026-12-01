<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resep', function (Blueprint $table) {
            $table->increments('id_resep');
            $table->unsignedInteger('id_paket')->unique(); // One-to-One
            $table->string('judul_resep');
            $table->string('estimasi_waktu');
            $table->text('langkah_masak');
            $table->integer('durasi_timer_detik')->default(0);
            $table->timestamps();

            $table->foreign('id_paket')
                ->references('id_paket')->on('paket_menu')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resep');
    }
};
