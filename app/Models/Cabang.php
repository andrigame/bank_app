<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cabang extends Model
{
    protected $table = 'cabang';

    public $timestamps = false;

    protected $fillable = [
        'kode_cabang', 'nama', 'alamat',
    ];

    public function teller()
    {
        return $this->hasMany(Teller::class);
    }

    public function rekening()
    {
        return $this->hasMany(Rekening::class);
    }
}