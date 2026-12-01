<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Resep extends Model
{
    protected $table = 'resep';

    protected $primaryKey = 'id_resep';

    protected $fillable = [
        'id_paket',
        'judul_resep',
        'estimasi_waktu',
        'langkah_masak',
        'durasi_timer_detik',
    ];

    protected $casts = [
        'durasi_timer_detik' => 'integer',
    ];

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketMenu::class, 'id_paket', 'id_paket');
    }
}
