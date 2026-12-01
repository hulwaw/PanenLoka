<?php

namespace App\Filament\Widgets;

use App\Models\PaketMenu;
use App\Models\Pesanan;
use Filament\Widgets\ChartWidget;

class DistribusiPesananChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Status Pesanan';

    protected static ?string $description = 'Proporsi alur pesanan katering dan penjelasan setiap status operasional.';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $maxHeight = '240px';

    protected static string $view = 'filament.widgets.distribusi-pesanan-chart';

    public ?string $filter = 'pesanan';

    protected function getViewData(): array
    {
        return [
            'stats' => $this->getDetailedStats(),
            'color' => $this->getColor(),
            'heading' => $this->getHeading(),
            'description' => $this->getDescription(),
            'filters' => $this->getFilters(),
            'cachedData' => $this->getCachedData(),
            'options' => $this->getOptions(),
            'type' => $this->getType(),
            'pollingInterval' => $this->getPollingInterval(),
        ];
    }

    public function updatedFilter(): void
    {
        $this->cachedData = null;
        $this->updateChartData();
    }

    protected function getFilters(): ?array
    {
        return [
            'pesanan' => 'Distribusi Status Pesanan',
            'kategori' => 'Kategori Paket Menu (Diet)',
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
                'tooltip' => [
                    'enabled' => true,
                ],
            ],
            'cutout' => '72%',
            'responsive' => true,
            'maintainAspectRatio' => false,
            'animation' => [
                'duration' => 500,
            ],
        ];
    }

    protected function getData(): array
    {
        $stats = $this->getDetailedStats();

        return [
            'datasets' => [
                [
                    'label' => $this->filter === 'kategori' ? 'Jumlah Paket' : 'Jumlah Pesanan',
                    'data' => array_column($stats['items'], 'count'),
                    'backgroundColor' => array_column($stats['items'], 'color'),
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                    'hoverOffset' => 6,
                ],
            ],
            'labels' => array_column($stats['items'], 'label'),
        ];
    }

    public function getDetailedStats(): array
    {
        if ($this->filter === 'kategori') {
            return $this->getKategoriMenuStats();
        }

        return $this->getStatusPesananStats();
    }

    protected function getStatusPesananStats(): array
    {
        $counts = Pesanan::query()
            ->selectRaw('status_pesanan, count(*) as total')
            ->groupBy('status_pesanan')
            ->pluck('total', 'status_pesanan')
            ->toArray();

        $totalPesanan = array_sum($counts);

        $definitions = [
            'Selesai' => [
                'color' => '#10B981', // Emerald
                'keterangan' => 'Makanan sudah diterima pemesan dan transaksi tuntas.',
            ],
            'Dikirim' => [
                'color' => '#0EA5E9', // Sky/Blue
                'keterangan' => 'Paket makanan sedang dalam perjalanan diantar oleh kurir.',
            ],
            'Diproses' => [
                'color' => '#F59E0B', // Amber
                'keterangan' => 'Pembayaran lunas, menu sedang dimasak di dapur pusat.',
            ],
            'Menunggu Verifikasi' => [
                'color' => '#F97316', // Orange
                'keterangan' => 'Bukti bayar diunggah pemesan, menunggu validasi admin.',
            ],
            'Menunggu Pembayaran' => [
                'color' => '#8B5CF6', // Purple
                'keterangan' => 'Tagihan dibuat, menunggu transfer dari pelanggan.',
            ],
            'Dibatalkan' => [
                'color' => '#EF4444', // Red
                'keterangan' => 'Pesanan dibatalkan atau waktu transfer telah kedaluwarsa.',
            ],
        ];

        $items = [];
        foreach ($definitions as $status => $meta) {
            $count = $counts[$status] ?? 0;
            $percentage = $totalPesanan > 0 ? round(($count / $totalPesanan) * 100, 1) : 0;

            $items[] = [
                'label' => $status,
                'count' => $count,
                'percentage' => $percentage,
                'color' => $meta['color'],
                'keterangan' => $meta['keterangan'],
            ];
        }

        $notice = null;
        $menungguVerifikasi = $counts['Menunggu Verifikasi'] ?? 0;
        if ($menungguVerifikasi > 0) {
            $notice = [
                'title' => 'Perhatian',
                'text' => "Terdapat {$menungguVerifikasi} pesanan yang telah mengunggah bukti bayar dan butuh verifikasi admin.",
            ];
        }

        return [
            'total' => $totalPesanan,
            'unit_label' => 'Total Pesanan',
            'summary_title' => 'Alur & Status Operasional',
            'summary_description' => 'Diagram di sebelah kiri menampilkan komposisi tahapan pesanan saat ini, disertai penjelasan singkat masing-masing status berikut.',
            'items' => $items,
            'action_notice' => $notice,
        ];
    }

    protected function getKategoriMenuStats(): array
    {
        $counts = PaketMenu::query()
            ->selectRaw('jenis, count(*) as total')
            ->groupBy('jenis')
            ->pluck('total', 'jenis')
            ->toArray();

        $totalPaket = array_sum($counts);

        $definitions = [
            'Diet' => [
                'label' => 'Diet Sehat',
                'color' => '#10B981', // Emerald
                'keterangan' => 'Menu kalori terukur & gizi seimbang untuk menjaga berat badan ideal.',
            ],
            'Bulking' => [
                'label' => 'Bulking (Protein Tinggi)',
                'color' => '#3B82F6', // Blue
                'keterangan' => 'Porsi ekstra dengan protein tinggi untuk pembentukan massa otot.',
            ],
            'Keto' => [
                'label' => 'Keto (Rendah Karbo)',
                'color' => '#F59E0B', // Amber
                'keterangan' => 'Tinggi lemak sehat nabati/hewani dengan karbohidrat minimal.',
            ],
            'Harian' => [
                'label' => 'Harian Keluarga',
                'color' => '#8B5CF6', // Purple
                'keterangan' => 'Variasi masakan nusantara sehat dan higienis untuk kebutuhan harian.',
            ],
        ];

        $items = [];
        foreach ($definitions as $key => $meta) {
            $count = $counts[$key] ?? 0;
            $percentage = $totalPaket > 0 ? round(($count / $totalPaket) * 100, 1) : 0;

            $items[] = [
                'label' => $meta['label'],
                'count' => $count,
                'percentage' => $percentage,
                'color' => $meta['color'],
                'keterangan' => $meta['keterangan'],
            ];
        }

        return [
            'total' => $totalPaket,
            'unit_label' => 'Total Paket',
            'summary_title' => 'Komposisi Kategori Menu di Katalog',
            'summary_description' => 'Diagram di sebelah kiri memetakan proporsi kategori makanan sehat yang tersedia untuk dipesan pelanggan.',
            'items' => $items,
            'action_notice' => null,
        ];
    }
}
