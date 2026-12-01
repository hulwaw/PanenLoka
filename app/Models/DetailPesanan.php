<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';

    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_pesanan',
        'id_paket',
        'jumlah_porsi',
        'subtotal',
    ];

    protected $casts = [
        'jumlah_porsi' => 'integer',
        'subtotal' => 'integer',
    ];

    protected static function booted(): void
    {
        // 1) Subtotal selalu dihitung otomatis: harga_per_porsi x jumlah_porsi
        static::saving(function (DetailPesanan $detail) {
            $harga = PaketMenu::query()
                ->whereKey($detail->id_paket)
                ->value('harga_per_porsi') ?? 0;

            $detail->subtotal = $harga * (int) $detail->jumlah_porsi;
        });

        // 2) total_harga pada pesanan diperbarui setiap detail dibuat/diubah/dihapus
        static::saved(fn (DetailPesanan $detail) => $detail->pesanan?->hitungTotal());
        static::deleted(fn (DetailPesanan $detail) => $detail->pesanan?->hitungTotal());
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketMenu::class, 'id_paket', 'id_paket');
    }
}
