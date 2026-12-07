<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgresPengerjaan extends Model
{
    use HasFactory;

    protected $table = 'progres_pengerjaan';

    protected $fillable = [
        'pengerjaan_id',
        'persentase',
        'keterangan',
        'tanggal_progres',
    ];

    protected function casts(): array
    {
        return [
            'persentase' => 'integer',
            'tanggal_progres' => 'datetime',
        ];
    }

    // Relasi ke tabel pengerjaan
    public function pengerjaan(): BelongsTo
    {
        return $this->belongsTo(Pengerjaan::class, 'pengerjaan_id');
    }
}
