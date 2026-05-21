<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    protected $fillable = [
        'tanggal_pengeluaran',
        'nama_pengeluaran',
        'kategori',
        'jumlah',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengeluaran' => 'date',
            'jumlah' => 'integer',
        ];
    }
}
