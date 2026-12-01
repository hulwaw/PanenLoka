<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PaketMenu extends Model
{
    protected $table = 'paket_menu';

    protected $primaryKey = 'id_paket';

    protected $fillable = [
        'nama_paket',
        'jenis',
        'deskripsi_isi',
        'harga_per_porsi',
        'stok_porsi',
        'foto_menu',
    ];

    protected $casts = [
        'harga_per_porsi' => 'integer',
        'stok_porsi' => 'integer',
    ];

    public function resep(): HasOne
    {
        return $this->hasOne(Resep::class, 'id_paket', 'id_paket');
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_paket', 'id_paket');
    }
}
