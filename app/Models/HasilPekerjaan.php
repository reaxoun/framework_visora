<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilPekerjaan extends Model
{
    use HasFactory;

    protected $table = 'hasil_pekerjaan';

    protected $fillable = [
        'pengerjaan_id',
        'nama_file',
        'path_file',
        'tipe_file',
        'ukuran_file',
        'versi',
        'status_hasil',
        'keterangan',
        'tanggal_upload',
    ];

    protected function casts(): array
    {
        return [
            'ukuran_file' => 'integer',
            'versi' => 'integer',
            'tanggal_upload' => 'datetime',
        ];
    }

    // Relasi ke tabel pengerjaan
    public function pengerjaan(): BelongsTo
    {
        return $this->belongsTo(
            Pengerjaan::class,
            'pengerjaan_id'
        );
    }
}
