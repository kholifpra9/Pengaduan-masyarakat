<?php

use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');
    

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/pengaduan', [PengaduanController::class, 'index'])
        ->name('pengaduans.index');

    Route::get('/pengaduan/belum-ditinjau', [PengaduanController::class, 'index'])
        ->name('pengaduans.belum');

    Route::get('/pengaduan/ditinjau', [PengaduanController::class, 'index'])
        ->name('pengaduans.ditinjau');

    Route::get('/pengaduan/selesai', [PengaduanController::class, 'index'])
        ->name('pengaduans.selesai');

    Route::get('/pengaduan/{pengaduan}', [PengaduanController::class,'show'])->name('pengaduans.show');
    Route::patch('/pengaduan/{pengaduan}/konfirmasi', [PengaduanController::class,'confirm'])
        ->name('pengaduans.confirm');

    Route::get('/pengaduans/{pengaduan}/pdf', [PengaduanController::class, 'downloadPdf'])
    ->name('pengaduans.pdf');
});

require __DIR__.'/auth.php';
