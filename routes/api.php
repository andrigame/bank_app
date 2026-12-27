<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RekeningController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TransaksiController;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());
    Route::get('/rekening', [RekeningController::class, 'index']);
    Route::get('/rekening/{rekening}', [RekeningController::class, 'show']);
    Route::post('/rekening/{rekening}/setor', [TransaksiController::class, 'setor']);
    Route::post('/rekening/{rekening}/transfer', [TransaksiController::class, 'transfer']);
    Route::post('/rekening/{rekening}/tarik', [TransaksiController::class, 'tarik']);
});