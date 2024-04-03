<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerananController;
use App\Http\Controllers\TetapanProfilController;
use App\Http\Controllers\PelaporanController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\TetapanPenggunaController;
use App\Http\Controllers\KriteriaKetidakpatuhanController;
use App\Http\Controllers\SkopSemakanController;
use App\Http\Controllers\SkopKriteriaController;
use App\Http\Controllers\AktivitiSemakanController;
use App\Http\Controllers\JenisAuditController;
use App\Http\Controllers\KakitanganController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\CawanganController;
use App\Http\Controllers\BahagianController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\UnitController;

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

// Authentication
Route::prefix('auth')->group(function () {
    Route::post('/sign-in', [AuthController::class, 'login']);
    Route::post('/sign-up', [AuthController::class, 'register']);
    Route::post('/sign-out', [AuthController::class, 'logout'])
        ->middleware('auth:sanctum');
});

// Route::group(['middleware' => ['auth:sanctum']], function () {
    // Get information about the authenticated user
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Get peranan
    Route::get('/get-peranan', [PerananController::class, 'getPeranan']);

    // Tetapan Profil Pengguna
    Route::put('/set-kata-laluan', [TetapanProfilController::class, 'resetPassword']);

    // Pelaporan
    Route::prefix('pelaporan')->group(function () {
        Route::post('/cari-kakitangan', [AuditController::class, 'search']);
        Route::get('/kakitangan/{kakitanganId}', [AuditController::class, 'show']);
        // Route::post('/kakitangan', [PelaporanController::class, 'create']);
        // Route::put('/kakitangan', [PelaporanController::class, 'update']);
        // Route::delete('/kakitangan', [PelaporanController::class, 'destroy']);
    });

    // Laporan
    Route::prefix('laporan')->group(function () {
        Route::get('/cari-laporan-ketidakpatuhan', [LaporanController::class, 'search']);
        Route::get('/laporan-ketidakpatuhan', [LaporanController::class, 'index']);
        // Route::post('/laporan-ketidakpatuhan', [LaporanController::class, 'create']);
        // Route::get('/laporan-ketidakpatuhan', [LaporanController::class, 'show']);
        // Route::put('/laporan-ketidakpatuhan', [LaporanController::class, 'update']);
        // Route::delete('/laporan-ketidakpatuhan', [LaporanController::class, 'destroy']);
    });

    // Tetapan Pengguna
    Route::prefix('tetapan-pengguna')->group(function () {
        Route::get('/tetapan-akses-pengguna', [TetapanPenggunaController::class, 'index']);
    });

    // Tetapan Kriteria
    Route::prefix('tetapan-kriteria')->group(function () {
        Route::post('/carian-kakitangan', [KakitanganController::class, 'search']);
        Route::get('/kakitangan', [KakitanganController::class, 'index']);
        Route::post('/kakitangan', [KakitanganController::class, 'store']);
        Route::put('/kakitangan/{kakitanganId}', [KakitanganController::class, 'update']);
        Route::delete('/kakitangan/{kakitanganId}', [KakitanganController::class, 'destroy']);

        Route::post('/carian-jenis-audit', [JenisAuditController::class, 'search']);
        Route::get('/jenis-audit', [JenisAuditController::class, 'index']);
        Route::post('/jenis-audit', [JenisAuditController::class, 'store']);
        Route::put('/jenis-audit/{jenisAuditId}', [JenisAuditController::class, 'update']);
        Route::delete('/jenis-audit/{jenisAuditId}', [JenisAuditController::class, 'destroy']);

        Route::post('/carian-skop-semakan', [SkopSemakanController::class, 'search']);
        Route::get('/skop-semakan', [SkopSemakanController::class, 'index']);
        Route::post('/skop-semakan', [SkopSemakanController::class, 'store']);
        Route::put('/skop-semakan/{skopSemakanId}', [SkopSemakanController::class, 'update']);
        Route::delete('/skop-semakan/{skopSemakanId}', [SkopSemakanController::class, 'destroy']);
        Route::get('/skop-semakan/display-skop-semakan', [SkopSemakanController::class, 'getSkopSemakan']);

        Route::post('/carian-skop-kriteria', [SkopKriteriaController::class, 'search']);
        Route::get('/skop-kriteria', [SkopKriteriaController::class, 'index']);
        Route::post('/skop-kriteria', [SkopKriteriaController::class, 'store']);
        Route::put('/skop-kriteria/{skopKriteriaId}', [SkopKriteriaController::class, 'update']);
        Route::delete('/skop-kriteria/{skopKriteriaId}', [SkopKriteriaController::class, 'destroy']);
        Route::get('/skop-kriteria/display-skop-kriteria', [SkopKriteriaController::class, 'getSkopKriteria']); // Display skop kriteria data to the front end

        Route::post('/carian-aktiviti-semakan', [AktivitiSemakanController::class, 'search']);
        Route::get('/aktiviti-semakan', [AktivitiSemakanController::class, 'index']);
        Route::post('/aktiviti-semakan', [AktivitiSemakanController::class, 'store']);
        Route::put('/aktiviti-semakan/{aktivitiSemakanId}', [AktivitiSemakanController::class, 'update']);
        Route::delete('/aktiviti-semakan/{aktivitiSemakanId}', [AktivitiSemakanController::class, 'destroy']);
        Route::get('/aktiviti-semakan/display-aktiviti-semakan', [AktivitiSemakanController::class, 'getAktivitiSemakan']);

        Route::post('/carian-kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'search']);
        Route::get('/kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'index']);
        Route::post('/kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'store']);
        Route::put('/kriteria-ketidakpatuhan/{kriteriaKetidakpatuhanId}', [KriteriaKetidakpatuhanController::class, 'update']);
        Route::delete('/kriteria-ketidakpatuhan/{kriteriaKetidakpatuhanId}', [KriteriaKetidakpatuhanController::class, 'destroy']);

        Route::post('/carian-wilayah', [WilayahController::class, 'search']);
        Route::get('/wilayah', [WilayahController::class, 'index']);
        Route::post('/wilayah', [WilayahController::class, 'store']);
        Route::put('/wilayah/{wilayahId}', [WilayahController::class, 'update']);
        Route::delete('/wilayah/{wilayahId}', [WilayahController::class, 'destroy']);
        Route::get('/wilayah/display-wilayah', [WilayahController::class, 'getWilayah']); // Display wilayah data to the front end

        Route::post('/carian-cawangan', [CawanganController::class, 'search']);
        Route::get('/cawangan', [CawanganController::class, 'index']);
        Route::post('/cawangan', [CawanganController::class, 'store']);
        Route::put('/cawangan/{cawanganId}', [CawanganController::class, 'update']);
        Route::delete('/cawangan/{cawanganId}', [CawanganController::class, 'destroy']);
        Route::get('/cawangan/display-cawangan', [CawanganController::class, 'getCawangan']); // Display wilayah data to the front end

        Route::post('/carian-bahagian', [BahagianController::class, 'search']);
        Route::get('/bahagian', [BahagianController::class, 'index']);
        Route::post('/bahagian', [BahagianController::class, 'store']);
        Route::put('/bahagian/{bahagianId}', [BahagianController::class, 'update']);
        Route::delete('/bahagian/{bahagianId}', [BahagianController::class, 'destroy']);
        Route::get('/bahagian/display-bahagian', [BahagianController::class, 'getBahagian']); // Display bahagian data to the front end

        Route::post('/carian-jabatan', [JabatanController::class, 'search']);
        Route::get('/jabatan', [JabatanController::class, 'index']);
        Route::post('/jabatan', [JabatanController::class, 'store']);
        Route::put('/jabatan/{jabatanId}', [JabatanController::class, 'update']);
        Route::delete('/jabatan/{jabatanId}', [JabatanController::class, 'destroy']);
        Route::get('/jabatan/display-jabatan', [JabatanController::class, 'getJabatan']); // Display bahagian data to the front end

        Route::post('/carian-unit', [UnitController::class, 'search']);
        Route::get('/unit', [UnitController::class, 'index']);
        Route::post('/unit', [UnitController::class, 'store']);
        Route::put('/unit/{unitId}', [UnitController::class, 'update']);
        Route::delete('/unit/{unitId}', [UnitController::class, 'destroy']);
        Route::get('/unit/display-unit', [UnitController::class, 'getUnit']); // Display wilayah data to the front end
    });
// });
