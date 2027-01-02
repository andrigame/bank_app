<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisRekening extends Model
{
    public $timestamps = false;
    protected $table = 'jenis_rekening';

    protected $fillable = [
        'nama',
        'setoran_awal_min',
        'saldo_min',
        'biaya_admin_bulanan',
    ];

    protected function casts(): array
    {
        return [
            'setoran_awal_min' => 'decimal:2',
            'saldo_min' => 'decimal:2',
            'biaya_admin_bulanan' => 'decimal:2',
        ];
    }
}
