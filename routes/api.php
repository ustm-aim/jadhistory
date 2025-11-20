<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerananController;
use App\Http\Controllers\TetapanProfilController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\LaporanIndividuController;
use App\Http\Controllers\LaporanRisikoTinggiController;
use App\Http\Controllers\NotisPeringatanController;
use App\Http\Controllers\LaporanKumulatifController;
use App\Http\Controllers\TetapanPenggunaController;
use App\Http\Controllers\KakitanganController;
use App\Http\Controllers\JawatanController;
use App\Http\Controllers\JenisAuditController;
use App\Http\Controllers\SkopSemakanController;
use App\Http\Controllers\SkopKriteriaController;
use App\Http\Controllers\AktivitiSemakanController;
use App\Http\Controllers\KriteriaKetidakpatuhanController;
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
    Route::post('/sign-in', [AuthController::class, 'login'])
        ->middleware(['checkAuditorStatus']);
    Route::post('/sign-up', [AuthController::class, 'register']);
    Route::post('/sign-out', [AuthController::class, 'logout'])
        ->middleware(['auth:sanctum']);

    // Forgot Password
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/verify-reset-code', [AuthController::class, 'verifyResetCode']);
    Route::post('/forgot-password-reset', [AuthController::class, 'forgotPasswordReset']);
});

// Privilege to role 1 & 2
Route::middleware(['auth:sanctum', 'checkRole:1,2', 'checkAuditorStatus'])->group(function () {
    // Get information about current authenticated user
    Route::get('/user', function (Request $request) {
        return $request->user();

        if (!$user) {
            return response()->json([
                'error' => 'Sila log masuk semula'
            ], 401);
        }

        return response()->json($user);
    });

    // Get peranan
    Route::get('/get-peranan', [PerananController::class, 'getPeranan']);

    // Tetapan Profil Pengguna
    Route::put('/set-kata-laluan', [TetapanProfilController::class, 'resetPassword']);

    // Laporan Individu
    Route::prefix('laporan-individu')->group(function () {
        // Ketidakpatuhan
        Route::get('/hasil-carian/ketidakpatuhan/{idKakitangan}', [LaporanIndividuController::class, 'indexKetidakpatuhan']);
        Route::post('/ketidakpatuhan', [LaporanIndividuController::class, 'storeKetidakpatuhan']);
        Route::put('/ketidakpatuhan/{auditId}', [LaporanIndividuController::class, 'updateKetidakpatuhan']);
        Route::delete('/ketidakpatuhan/{auditId}', [LaporanIndividuController::class, 'destroyKetidakpatuhan']);
        Route::post('/ketidakpatuhan/{auditId}/notis-peringatan', [NotisPeringatanController::class, 'storeNotisPeringatanKetidakpatuhan']);
        Route::delete('/ketidakpatuhan/notis-peringatan/{auditPeringatanId}', [NotisPeringatanController::class, 'destroyNotisPeringatanKetidakpatuhan']);

        // Risiko Tinggi
        Route::get('/hasil-carian/risiko-tinggi/{idKakitangan}', [LaporanIndividuController::class, 'indexRisikoTinggi']);
        Route::post('/risiko-tinggi', [LaporanIndividuController::class, 'storeRisikoTinggi']);
        Route::put('/risiko-tinggi/{risikoId}', [LaporanIndividuController::class, 'updateRisikoTinggi']);
        Route::delete('/risiko-tinggi/{risikoId}', [LaporanIndividuController::class, 'destroyRisikoTinggi']);
        Route::post('/risiko-tinggi/{risikoId}/notis-peringatan', [NotisPeringatanController::class, 'storeNotisPeringatanKetidakpatuhan']);
        Route::delete('/risiko-tinggi/notis-peringatan/{risikoPeringatanId}', [NotisPeringatanController::class, 'destroyNotisPeringatanKetidakpatuhan']);
    });

    // Laporan Kumulatif
    Route::prefix('laporan-kumulatif')->group(function () {
        Route::get('/ketidakpatuhan', [LaporanKumulatifController::class, 'indexKetidakpatuhan']);
        Route::get('/risiko-tinggi', [LaporanKumulatifController::class, 'indexRisikoTinggi']);
    });

    // Tetapan Kriteria
    Route::prefix('tetapan-kriteria')->group(function () {
        // Kakitangan
        Route::post('/carian-kakitangan', [KakitanganController::class, 'search']);
        Route::get('/kakitangan', [KakitanganController::class, 'index']);
        Route::post('/kakitangan', [KakitanganController::class, 'store']);
        Route::put('/kakitangan/{kakitanganId}', [KakitanganController::class, 'update']);
        Route::delete('/kakitangan/{kakitanganId}', [KakitanganController::class, 'destroy']);

        // Jawatan
        Route::post('/carian-jawatan', [JawatanController::class, 'search']);
        Route::get('/jawatan', [JawatanController::class, 'index']);
        Route::post('/jawatan', [JawatanController::class, 'store']);
        Route::put('/jawatan/{jawatanId}', [JawatanController::class, 'update']);
        Route::delete('/jawatan/{jawatanId}', [JawatanController::class, 'destroy']);
        Route::get('/jawatan/display-jawatan', [JawatanController::class, 'getJawatan']);

        // Wilayah
        Route::post('/carian-wilayah', [WilayahController::class, 'search']);
        Route::get('/wilayah', [WilayahController::class, 'index']);
        Route::post('/wilayah', [WilayahController::class, 'store']);
        Route::put('/wilayah/{wilayahId}', [WilayahController::class, 'update']);
        Route::delete('/wilayah/{wilayahId}', [WilayahController::class, 'destroy']);
        Route::get('/wilayah/display-wilayah', [WilayahController::class, 'getWilayah']); // Display wilayah data to the front end

        // Cawangan
        Route::post('/carian-cawangan', [CawanganController::class, 'search']);
        Route::get('/cawangan', [CawanganController::class, 'index']);
        Route::post('/cawangan', [CawanganController::class, 'store']);
        Route::put('/cawangan/{cawanganId}', [CawanganController::class, 'update']);
        Route::delete('/cawangan/{cawanganId}', [CawanganController::class, 'destroy']);
        Route::get('/cawangan/display-cawangan', [CawanganController::class, 'getCawangan']); // Display wilayah data to the front end

        // Bahagian
        Route::post('/carian-bahagian', [BahagianController::class, 'search']);
        Route::get('/bahagian', [BahagianController::class, 'index']);
        Route::post('/bahagian', [BahagianController::class, 'store']);
        Route::put('/bahagian/{bahagianId}', [BahagianController::class, 'update']);
        Route::delete('/bahagian/{bahagianId}', [BahagianController::class, 'destroy']);
        Route::get('/bahagian/display-bahagian', [BahagianController::class, 'getBahagian']); // Display bahagian data to the front end

        // Jabatan
        Route::post('/carian-jabatan', [JabatanController::class, 'search']);
        Route::get('/jabatan', [JabatanController::class, 'index']);
        Route::post('/jabatan', [JabatanController::class, 'store']);
        Route::put('/jabatan/{jabatanId}', [JabatanController::class, 'update']);
        Route::delete('/jabatan/{jabatanId}', [JabatanController::class, 'destroy']);
        Route::get('/jabatan/display-jabatan', [JabatanController::class, 'getJabatan']); // Display bahagian data to the front end

        // Unit
        Route::post('/carian-unit', [UnitController::class, 'search']);
        Route::get('/unit', [UnitController::class, 'index']);
        Route::post('/unit', [UnitController::class, 'store']);
        Route::put('/unit/{unitId}', [UnitController::class, 'update']);
        Route::delete('/unit/{unitId}', [UnitController::class, 'destroy']);
        Route::get('/unit/display-unit', [UnitController::class, 'getUnit']); // Display wilayah data to the front end

        // Jenis Audit
        Route::post('/carian-jenis-audit', [JenisAuditController::class, 'search']);
        Route::get('/jenis-audit', [JenisAuditController::class, 'index']);
        Route::post('/jenis-audit', [JenisAuditController::class, 'store']);
        Route::put('/jenis-audit/{jenisAuditId}', [JenisAuditController::class, 'update']);
        Route::delete('/jenis-audit/{jenisAuditId}', [JenisAuditController::class, 'destroy']);
        Route::get('/jenis-audit/display-jenis-audit', [JenisAuditController::class, 'getJenisAudit']);

        // Skop Semakan
        Route::post('/carian-skop-semakan', [SkopSemakanController::class, 'search']);
        Route::get('/skop-semakan', [SkopSemakanController::class, 'index']);
        Route::post('/skop-semakan', [SkopSemakanController::class, 'store']);
        Route::put('/skop-semakan/{skopSemakanId}', [SkopSemakanController::class, 'update']);
        Route::delete('/skop-semakan/{skopSemakanId}', [SkopSemakanController::class, 'destroy']);
        Route::get('/skop-semakan/display-skop-semakan', [SkopSemakanController::class, 'getSkopSemakan']);

        // Skop Kriteria
        Route::post('/carian-skop-kriteria', [SkopKriteriaController::class, 'search']);
        Route::get('/skop-kriteria', [SkopKriteriaController::class, 'index']);
        Route::post('/skop-kriteria', [SkopKriteriaController::class, 'store']);
        Route::put('/skop-kriteria/{skopKriteriaId}', [SkopKriteriaController::class, 'update']);
        Route::delete('/skop-kriteria/{skopKriteriaId}', [SkopKriteriaController::class, 'destroy']);
        Route::get('/skop-kriteria/display-skop-kriteria', [SkopKriteriaController::class, 'getSkopKriteria']); // Display skop kriteria data to the front end

        // Aktiviti Semakan
        Route::post('/carian-aktiviti-semakan', [AktivitiSemakanController::class, 'search']);
        Route::get('/aktiviti-semakan', [AktivitiSemakanController::class, 'index']);
        Route::post('/aktiviti-semakan', [AktivitiSemakanController::class, 'store']);
        Route::put('/aktiviti-semakan/{aktivitiSemakanId}', [AktivitiSemakanController::class, 'update']);
        Route::delete('/aktiviti-semakan/{aktivitiSemakanId}', [AktivitiSemakanController::class, 'destroy']);
        Route::get('/aktiviti-semakan/display-aktiviti-semakan', [AktivitiSemakanController::class, 'getAktivitiSemakan']);

        // Kriteria Ketidakpatuhan
        Route::post('/carian-kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'search']);
        Route::get('/kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'index']);
        Route::post('/kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'store']);
        Route::put('/kriteria-ketidakpatuhan/{kriteriaKetidakpatuhanId}', [KriteriaKetidakpatuhanController::class, 'update']);
        Route::delete('/kriteria-ketidakpatuhan/{kriteriaKetidakpatuhanId}', [KriteriaKetidakpatuhanController::class, 'destroy']);
    });

    // Populate data - Choose data from option
    Route::prefix('option')->group(function () {
        Route::get('/get-jawatan', [JawatanController::class, 'getJawatan']);

        Route::get('/get-wilayah', [WilayahController::class, 'getWilayah']);
        Route::get('/get-cawangan', [CawanganController::class, 'getCawangan']);

        Route::get('/get-bahagian', [BahagianController::class, 'getBahagian']);
        Route::get('/get-jabatan', [JabatanController::class, 'getJabatan']);
        Route::get('/get-unit', [UnitController::class, 'getUnit']);

        Route::get('/get-jenis-audit', [JenisAuditController::class, 'getJenisAudit']);
        Route::get('/get-skop-semakan', [SkopSemakanController::class, 'getSkopSemakan']);
        Route::get('/get-skop-kriteria', [SkopKriteriaController::class, 'getSkopKriteria']);
        Route::get('/get-aktiviti-semakan', [AktivitiSemakanController::class, 'getAktivitiSemakan']);
        Route::get('/get-kriteria-ketidakpatuhan', [KriteriaKetidakpatuhanController::class, 'getKriteriaKetidakpatuhan']);
    });
});

// Tetapan Pengguna
Route::prefix('tetapan-pengguna')->group(function () {
    Route::middleware(['auth:sanctum', 'checkRole:2'])->group(function () {
        // Permohonan Akses
        Route::get('/tetapan-akses-pengguna/permohonan-akses', [TetapanPenggunaController::class, 'indexPermohonanAkses']);
        Route::put('/permohonan-akses/benar-akses/{userId}', [TetapanPenggunaController::class, 'giveAccess']);
        Route::put('/permohonan-akses/tolak-akses/{userId}', [TetapanPenggunaController::class, 'rejectAccess']);

        // Senarai Pengguna
        Route::get('/tetapan-akses-pengguna/senarai-pengguna', [TetapanPenggunaController::class, 'indexSenaraiPengguna']);
        Route::put('/senarai-pengguna/peranan/{userId}', [TetapanPenggunaController::class, 'updateUserLevel']);
        Route::put('/senarai-pengguna/benar-akses/{userId}', [TetapanPenggunaController::class, 'allowAccess']);
        Route::put('/senarai-pengguna/sekat-akses/{userId}', [TetapanPenggunaController::class, 'blockAccess']);
        Route::delete('/senarai-pengguna/{userId}', [TetapanPenggunaController::class, 'destroyAccess']);
    });
});
