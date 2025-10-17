<?php

use App\Http\Controllers\Api\ApiPengaduanController as ApiApiPengaduanController;
use App\Http\Controllers\Api\Auth\ApiAuthController;
use App\Http\Controllers\ApiPengaduanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


//register
Route::post('/register', [ApiAuthController::class, 'register']);
//login
Route::post('/login', [ApiAuthController::class, 'apiLogin']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
//logout
Route::middleware('auth:sanctum')->post('/logout', function (Request $request) {
    $user = $request->user();
    $name = $user->name;

    $user->currentAccessToken()->delete();

    return response()->json([
        'message' => "Akun $name telah logout.",
    ]);
});

Route::post('/buatAduan', [ApiApiPengaduanController::class, 'buatAduan']);
Route::middleware('auth:api')->get('/riwayat', [ApiApiPengaduanController::class, 'getRiwayatPengaduan']);
Route::put('/pengaduan/selesai/{id}', [ApiApiPengaduanController::class, 'updateStatusPengaduan']);

Route::get('/ping', function () {
    return response()->json([
        'message' => 'wuish 🚀',
    ]);
});

