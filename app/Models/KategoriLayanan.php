<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriLayanan extends Model
{
    use HasFactory;

    protected $table = 'kategori_layanan';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'foto',
        'status',
    ];

    public function paketLayanan(): HasMany
    {
        return $this->hasMany(PaketLayanan::class, 'kategori_layanan_id');
    }

    public function fotoUrl(): ?string
    {
        if (! empty($this->foto)) {
            return str_starts_with($this->foto, 'images/')
                ? asset($this->foto)
                : route('kategori-layanan.photo', $this->id);
        }

        $lower = mb_strtolower(trim((string) $this->nama_kategori));
        if ($lower === 'video editing') {
            return asset('images/poster-visora-video-editing.png');
        }
        if ($lower === 'desain grafis') {
            return asset('images/poster-visora-desain-grafis.png');
        }

        return null;
    }
}
