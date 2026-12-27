<?php

namespace Database\Seeders;

use App\Models\Cabang;
use App\Models\JenisRekening;
use App\Models\Nasabah;
use App\Models\Rekening;
use Illuminate\Database\Seeder;

class DataContohSeeder extends Seeder
{
    public function run(): void
    {
        $cabang = Cabang::firstOrCreate(
            ['kode_cabang' => 'CB001'],
            ['nama' => 'Cabang Utama', 'alamat' => 'Jl. Contoh No. 1']
        );

        $jenis = JenisRekening::firstOrCreate(
            ['nama' => 'Tabungan'],
            ['setoran_awal_min' => 50000, 'saldo_min' => 20000, 'biaya_admin_bulanan' => 5000]
        );

        $nasabah = Nasabah::firstOrCreate(
            ['nik' => '0000000000000001'],
            [
                'nama' => 'Budi Contoh',
                'alamat' => 'Jl. Contoh No. 2',
                'no_hp' => '080000000000',
                'tanggal_lahir' => '2000-01-01',
                'tanggal_daftar' => now()->toDateString(),
            ]
        );

        Rekening::firstOrCreate(
            ['nomor_rekening' => '100000000001'],
            [
                'nasabah_id' => $nasabah->id,
                'jenis_rekening_id' => $jenis->id,
                'cabang_id' => $cabang->id,
                'saldo' => 500000,
                'tanggal_buka' => now()->toDateString(),
                'status' => 'aktif',
            ]
        );
    }
}