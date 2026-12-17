<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\JadwalDokterApiController;
use App\Http\Controllers\Api\ReservasiApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/auth/login', [AuthApiController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthApiController::class, 'logout']);
        Route::get('/user', function (Request $request) {
            return response()->json([
                'success' => true,
                'message' => 'Profil pengguna berhasil diambil.',
                'data' => $request->user()->load('pasien'),
            ]);
        });

        Route::get('/jadwal-dokters', [JadwalDokterApiController::class, 'index']);
        Route::get('/dokters/{dokter}/jadwal', [JadwalDokterApiController::class, 'byDokter']);
        Route::post('/jadwal-dokters/{jadwalDokter}/reservasi', [ReservasiApiController::class, 'bookSlot']);

        Route::get('/reservasis', [ReservasiApiController::class, 'index']);
        Route::get('/reservasis/{id}', [ReservasiApiController::class, 'show']);
        Route::post('/reservasis', [ReservasiApiController::class, 'store']);
        Route::match(['put', 'patch'], '/reservasis/{id}', [ReservasiApiController::class, 'update']);
        Route::delete('/reservasis/{id}', [ReservasiApiController::class, 'destroy']);
    });
});
