<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisRekening extends Model
{
    protected $table = 'jenis_rekening';

    public $timestamps = false;

    protected $fillable = [
        'nama', 'setoran_awal_min', 'saldo_min', 'biaya_admin_bulanan',
    ];

    public function rekening()
    {
        return $this->hasMany(Rekening::class);
    }
}