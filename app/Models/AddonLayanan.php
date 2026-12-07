<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AddonLayanan extends Model
{
    use HasFactory;

    protected $table = 'addon_layanan';

    protected $fillable = [
        'nama_addon',
        'deskripsi',
        'harga',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }
}
