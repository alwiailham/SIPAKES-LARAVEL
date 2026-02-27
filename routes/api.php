<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UmkmController;
use App\Http\Controllers\Api\WisataController;
use App\Http\Controllers\Api\BeritaController;
use App\Http\Controllers\Api\ActivitylogController;
use App\Http\Controllers\Api\RwController;
use App\Http\Controllers\Api\RtController;
use App\Models\Berita;
use App\Models\Wisata;
use Illuminate\Http\Request;


/*
|--------------------------------------------------------------------------|
| AUTH
|--------------------------------------------------------------------------|
*/
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/me', function (Request $request) {
    return $request->user();
});


/*
|--------------------------------------------------------------------------|
| PUBLIC (Tanpa Login - Masyarakat Umum)
|--------------------------------------------------------------------------|
*/
Route::get('/public/umkm', [UmkmController::class, 'publicIndex']);
Route::get('/public/wisata', [WisataController::class, 'publicIndex']);
Route::get('/public/berita', [BeritaController::class, 'publicIndex']);

/*
|--------------------------------------------------------------------------|
| PROTECTED (Login Required)
|--------------------------------------------------------------------------|
*/
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // ADMIN
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/overview', [UserController::class, 'overview']);

        Route::get('/rw', [RwController::class, 'index']);
        Route::post('/rw', [RwController::class, 'store']);
        Route::put('/rw/{id}', [RwController::class, 'update']);
        Route::delete('/rw/{id}', [RwController::class, 'destroy']);

        Route::get('/rt', [RtController::class, 'index']);
        Route::post('/rt', [RtController::class, 'store']);
        Route::put('/rt/{id}', [RtController::class, 'update']);
        Route::delete('/rt/{id}', [RtController::class, 'destroy']);

            //ADMIN
        Route::post('/admin', [UserController::class, 'createAdmin']);
            //RT
    Route::get('/akun-rt', [UserController::class, 'akunRt']);
    Route::post('/akun-rt', [UserController::class, 'createRtAccount']);
    Route::put('/akun-rt/{id}', [UserController::class, 'updateRt']);
Route::delete('/akun-rt/{id}', [UserController::class, 'destroy']);

        
            //UMKM
        Route::get('/admin/umkm', [UmkmController::class, 'adminIndex']);
        Route::get('/admin/umkm/{id}', [UmkmController::class, 'adminShow']);
        Route::delete('/admin/umkm/{id}', [UmkmController::class, 'adminDestroy']);

            //Wisata
        Route::get('/admin/wisata', [WisataController::class, 'adminIndex']);
        Route::get('/admin/wisata/{id}', [WisataController::class, 'adminShow']);
        Route::delete('/admin/wisata/{id}', [WisataController::class, 'adminDestroy']);
            //Berita
        Route::get('/admin/berita', [BeritaController::class, 'adminIndex']);
        Route::get('/admin/berita/{id}', [BeritaController::class, 'adminShow']);
        Route::delete('/admin/berita/{id}', [BeritaController::class, 'adminDestroy']);

        Route::delete('/admin/umkm/{id}', [UmkmController::class, 'destroy']);
        Route::delete('/admin/wisata/{id}', [WisataController::class, 'destroy']);
        Route::delete('/admin/berita/{id}', [BeritaController::class, 'destroy']);

        Route::get('/admin/activity-logs', [ActivitylogController::class, 'index']);
        Route::delete('/admin/activity-logs/{id}', [ActivitylogController::class, 'destroy']);
    });

    // KETUA RT
    Route::middleware('role:rt')->group(function () {
        Route::get('/umkm', [UmkmController::class, 'index']);
        Route::post('/umkm', [UmkmController::class, 'store']);
        Route::get('/umkm/{id}', [UmkmController::class, 'show']);
        Route::put('/umkm/{id}', [UmkmController::class, 'update']);
        Route::delete('/umkm/{id}', [UmkmController::class, 'destroy']);

        Route::get('/wisata', [WisataController::class, 'index']);
        Route::post('/wisata', [WisataController::class, 'store']);
        Route::get('/wisata/{id}', [wisataController::class, 'show']);
        Route::put('/wisata/{id}', [wisataController::class, 'update']);
        Route::delete('/wisata/{id}', [WisataController::class, 'destroy']);

        Route::get('/berita', [BeritaController::class, 'index']);
        Route::post('/berita', [BeritaController::class, 'store']);
        Route::get('/berita/{id}', [BeritaController::class, 'show']);
        Route::put('/berita/{id}', [BeritaController::class, 'update']);
        Route::delete('/berita/{id}', [BeritaController::class, 'destroy']);

        Route::get('/rt/activity-logs', [ActivitylogController::class, 'myLogs']);
    });
});
