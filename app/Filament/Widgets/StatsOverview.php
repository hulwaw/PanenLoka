<?php

namespace App\Filament\Widgets;

use App\Models\PaketMenu;
use App\Models\Pesanan;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        // Pendapatan = total pesanan yang sudah dibayar & berjalan/selesai
        $pendapatan = (int) Pesanan::query()
            ->whereIn('status_pesanan', ['Diproses', 'Dikirim', 'Selesai'])
            ->sum('total_harga');

        return [
            Stat::make('Total Pengguna', User::count())
                ->description('Admin, customer, chef, dan kurir')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Total Paket Menu', PaketMenu::count())
                ->description('Paket aktif di katalog')
                ->descriptionIcon('heroicon-m-cake')
                ->color('info'),

            Stat::make('Total Pesanan', Pesanan::count())
                ->description(Pesanan::where('status_pesanan', 'Menunggu Verifikasi')->count() . ' menunggu verifikasi')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('warning'),

            Stat::make('Total Pendapatan', 'Rp ' . number_format($pendapatan, 0, ',', '.'))
                ->description('Pesanan diproses, dikirim, dan selesai')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
        ];
    }
}
