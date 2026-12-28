<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rekening;

class RekeningController extends Controller
{
    private array $relasi = ['nasabah:id,nama', 'jenisRekening:id,nama', 'cabang:id,nama'];

    public function index()
    {
        return response()->json(Rekening::with($this->relasi)->paginate(10));
    }

    public function show(Rekening $rekening)
    {
        return response()->json($rekening->load($this->relasi));
    }
}