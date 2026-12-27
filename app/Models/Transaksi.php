<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    public $timestamps = false;

    protected $fillable = [
        'kode_transaksi', 'rekening_id', 'rekening_tujuan_id', 'teller_id',
        'jenis', 'jumlah', 'saldo_setelah', 'waktu', 'status', 'keterangan',
    ];

    public function rekening()
    {
        return $this->belongsTo(Rekening::class);
    }

    public function rekeningTujuan()
    {
        return $this->belongsTo(Rekening::class, 'rekening_tujuan_id');
    }

    public function teller()
    {
        return $this->belongsTo(Teller::class);
    }
}