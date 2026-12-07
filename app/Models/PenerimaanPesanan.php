<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PenerimaanPesanan extends Model
{
    use HasFactory;

    protected $table = 'penerimaan_pesanan';

    protected $fillable = [
        'penugasan_id',
        'status_penerimaan',
        'alasan',
        'tanggal_respon',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_respon' => 'datetime',
        ];
    }
}
