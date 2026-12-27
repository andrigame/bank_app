<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nasabah extends Model
{
    protected $table = 'nasabah';

    public $timestamps = false;

    protected $fillable = [
        'nama', 'nik', 'alamat', 'no_hp', 'tanggal_lahir', 'tanggal_daftar',
    ];

    public function rekening()
    {
        return $this->hasMany(Rekening::class);
    }
}