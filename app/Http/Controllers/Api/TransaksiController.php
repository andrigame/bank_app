<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rekening;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function setor(Request $request, Rekening $rekening)
    {
        $data = $this->cek($request);

        return DB::transaction(function () use ($data, $rekening) {
            $rekening = Rekening::lockForUpdate()->findOrFail($rekening->id);
            abort_if($rekening->status !== 'aktif', 422, 'Rekening tidak aktif');

            $rekening->increment('saldo', $data['jumlah']);

            return $this->catat('setor', $rekening, $data);
        });
    }

    public function tarik(Request $request, Rekening $rekening)
    {
        $data = $this->cek($request);

        return DB::transaction(function () use ($data, $rekening) {
            $rekening = Rekening::lockForUpdate()->findOrFail($rekening->id);
            abort_if($rekening->status !== 'aktif', 422, 'Rekening tidak aktif');
            abort_if($rekening->saldo - $data['jumlah'] < $rekening->jenisRekening->saldo_min, 422, 'Saldo tidak cukup');

            $rekening->decrement('saldo', $data['jumlah']);

            return $this->catat('tarik', $rekening, $data);
        });
    }

    public function transfer(Request $request, Rekening $rekening)
    {
        $data = $this->cek($request, [
            'rekening_tujuan_id' => 'required|integer|exists:rekening,id',
        ]);
        abort_if((int) $data['rekening_tujuan_id'] === $rekening->id, 422, 'Tidak bisa transfer ke rekening sendiri');

        return DB::transaction(function () use ($data, $rekening) {
            $semua = Rekening::whereIn('id', [$rekening->id, $data['rekening_tujuan_id']])
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            $asal = $semua[$rekening->id];
            $tujuan = $semua[$data['rekening_tujuan_id']];

            abort_if($asal->status !== 'aktif' || $tujuan->status !== 'aktif', 422, 'Rekening tidak aktif');
            abort_if($asal->saldo - $data['jumlah'] < $asal->jenisRekening->saldo_min, 422, 'Saldo tidak cukup');

            $asal->decrement('saldo', $data['jumlah']);
            $tujuan->increment('saldo', $data['jumlah']);

            return $this->catat('transfer', $asal, $data);
        });
    }

    private function cek(Request $request, array $tambahan = []): array
    {
        return $request->validate($tambahan + [
            'jumlah' => 'required|integer|min:1000|max:100000000',
            'keterangan' => 'nullable|string|max:255',
        ]);
    }

    private function catat(string $jenis, Rekening $rekening, array $data)
    {
        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX' . Str::upper(Str::random(13)),
            'rekening_id' => $rekening->id,
            'rekening_tujuan_id' => $data['rekening_tujuan_id'] ?? null,
            'jenis' => $jenis,
            'jumlah' => $data['jumlah'],
            'saldo_setelah' => $rekening->refresh()->saldo,
            'waktu' => now(),
            'status' => 'berhasil',
            'keterangan' => $data['keterangan'] ?? null,
        ]);

        return response()->json($transaksi, 201);
    }
}