<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rekening extends Model
{
    protected $table = 'rekening';

    public $timestamps = false;

    protected $fillable = [
        'nomor_rekening', 'nasabah_id', 'jenis_rekening_id', 'cabang_id',
        'saldo', 'tanggal_buka', 'status',
    ];

    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }

    public function jenisRekening()
    {
        return $this->belongsTo(JenisRekening::class);
    }

    public function cabang()
    {
        return $this->belongsTo(Cabang::class);
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}