<?php

use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PermohonanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/permohonan');

Route::get('/permohonan', [PermohonanController::class, 'index'])->name('permohonan.index');
Route::get('/permohonan/baru', [PermohonanController::class, 'create'])->name('permohonan.create');
Route::post('/permohonan', [PermohonanController::class, 'store'])->name('permohonan.store');
Route::get('/permohonan/{kode}', [PermohonanController::class, 'show'])->name('permohonan.show');
Route::post('/permohonan/{kode}/status', [PermohonanController::class, 'ubahStatus'])->name('permohonan.status');

Route::get('/laporan.csv', [LaporanController::class, 'csv'])->name('laporan.csv');
