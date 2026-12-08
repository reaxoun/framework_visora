<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penugasan extends Model
{
    use HasFactory;

    protected $table = 'penugasan';

    protected $fillable = [
        'pemesanan_id',
        'admin_id',
        'eksekutor_id',
        'tanggal_penugasan',
        'status_penugasan',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_penugasan' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function eksekutor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'eksekutor_id');
    }

    public function penerimaan(): HasOne
    {
        return $this->hasOne(PenerimaanPesanan::class, 'penugasan_id');
    }

    public function pengerjaan(): HasOne
    {
        return $this->hasOne(Pengerjaan::class, 'penugasan_id');
    }
}
