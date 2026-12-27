<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teller extends Model
{
    protected $table = 'teller';

    public $timestamps = false;

    protected $fillable = [
        'cabang_id', 'nip', 'nama', 'password_hash', 'status',
    ];

    protected $hidden = ['password_hash'];

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}