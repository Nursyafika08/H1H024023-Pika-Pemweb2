<?php

use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\MatakuliahController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\ProgramStudi;
use App\Http\Resources\MahasiswaResource;

Route::get('/program-studi/{programStudi}/mahasiswa', function (ProgramStudi $programStudi) {
    return MahasiswaResource::collection(
        $programStudi->mahasiswa()->with('programStudi')->paginate(10)
    );
});

Route::get('/status', function () {
    return response()->json([
        'sukses' => true,
        'pesan' => 'API Pemweb II aktif',
        'waktu' => now()->toIso8601String(),
    ]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('mahasiswa', MahasiswaController::class);
Route::apiResource('matakuliah', MatakuliahController::class);