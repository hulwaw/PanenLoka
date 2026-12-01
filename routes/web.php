<?php

use App\Models\DetailPesanan;
use App\Models\PaketMenu;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing', [
        'totalPengguna' => User::count(),
        'totalPaket' => PaketMenu::count(),
        'totalPesanan' => Pesanan::count(),
        'totalPorsi' => (int) DetailPesanan::sum('jumlah_porsi'),
        'paketTerbaru' => PaketMenu::latest('id_paket')->take(6)->get(),
    ]);
})->name('landing');
