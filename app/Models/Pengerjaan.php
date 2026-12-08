<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengerjaan extends Model
{
    use HasFactory;

    protected $table = 'pengerjaan';

    protected $fillable = [
        'penugasan_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_pengerjaan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(Penugasan::class, 'penugasan_id');
    }

    public function progres(): HasMany
    {
        return $this->hasMany(ProgresPengerjaan::class, 'pengerjaan_id');
    }

    public function hasil(): HasMany
    {
        return $this->hasMany(HasilPekerjaan::class, 'pengerjaan_id');
    }
}
