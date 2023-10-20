<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KriteriaKetidakpatuhanController;
use App\Http\Controllers\SkopKriteriaController;
use App\Http\Controllers\SkopSemakanController;
use App\Http\Controllers\JenisAuditController;
use App\Http\Controllers\KakitanganController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\CawanganController;
use App\Http\Controllers\BahagianController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\UnitController;
use App\Models\Bahagian;
use App\Models\Cawangan;
use App\Models\Jabatan;
use App\Models\JenisAudit;
use App\Models\Kakitangan;
use App\Models\SkopSemakan;
use App\Models\Wilayah;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Tetapan Kriteria
Route::prefix('tetapan-kriteria')->group(function () {
    Route::get('/kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'index']);
    Route::post('/kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'store']);

    Route::get('/skop-kriteria', [SkopKriteriaController::class, 'index']);
    Route::post('/skop-kriteria', [SkopKriteriaController::class, 'store']);
    Route::put('/skop-kriteria/{skopKriteriaId}', [SkopKriteriaController::class, 'update']);
    Route::get('/skop-kriteria/display-skop-kriteria', [SkopKriteriaController::class, 'getSkopKriteria']); // Display skop kriteria data to the front end

    Route::get('/skop-semakan', [SkopSemakanController::class, 'index']);
    Route::post('/skop-semakan', [SkopSemakanController::class, 'store']);
    Route::put('/skop-semakan/{skopSemakanAuditId}', [SkopSemakanController::class, 'update']);

    Route::get('/jenis-audit', [JenisAuditController::class, 'index']);
    Route::post('/jenis-audit', [JenisAuditController::class, 'store']);
    Route::put('/jenis-audit/{jenisAuditId}', [JenisAuditController::class, 'update']);

    Route::get('/kakitangan', [KakitanganController::class, 'index']);
    Route::post('/kakitangan', [KakitanganController::class, 'store']);

    Route::get('/wilayah', [WilayahController::class, 'index']);
    Route::post('/wilayah', [WilayahController::class, 'store']);
    Route::put('/wilayah/{wilayahId}', [WilayahController::class, 'update']);
    Route::get('/wilayah/display-wilayah', [WilayahController::class, 'getWilayah']); // Display wilayah data to the front end

    Route::get('/cawangan', [CawanganController::class, 'index']);
    Route::post('/cawangan', [CawanganController::class, 'store']);
    Route::put('/cawangan/{cawanganId}', [CawanganController::class, 'update']);

    Route::get('/bahagian', [BahagianController::class, 'index']);
    Route::post('/bahagian', [BahagianController::class, 'store']);
    Route::put('/bahagian/{bahagianId}', [BahagianController::class, 'update']);
    Route::get('/bahagian/display-bahagian', [BahagianController::class, 'getBahagian']); // Display bahagian data to the front end

    Route::get('/jabatan', [JabatanController::class, 'index']);
    Route::post('/jabatan', [JabatanController::class, 'store']);
    Route::put('/jabatan/{jabatanId}', [JabatanController::class, 'update']);
    Route::get('/jabatan/display-jabatan', [JabatanController::class, 'getJabatan']); // Display bahagian data to the front end

    Route::get('/unit', [UnitController::class, 'index']);
    Route::post('/unit', [UnitController::class, 'store']);
    Route::put('/unit/{unitId}', [UnitController::class, 'update']);
});