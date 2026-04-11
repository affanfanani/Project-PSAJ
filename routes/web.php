<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\BerkasController;

/*
|--------------------------------------------------------------------------|
| AUTH VIEW & PROCESS
|--------------------------------------------------------------------------|
*/
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register');

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------|
| USER (LOGIN)
|--------------------------------------------------------------------------|
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard']);

    Route::get('/profile', function () {
        return view('pages.profile.index');
    })->name('profile');

    // permohonan user
    Route::get('/permohonan', [PengajuanController::class, 'index'])->name('permohonan.index');
    Route::get('/permohonan/create', [PengajuanController::class, 'create'])->name('permohonan.create');
    Route::post('/permohonan', [PengajuanController::class, 'store'])->name('permohonan.store');
    Route::get('/permohonan/{id}', [PengajuanController::class, 'show'])->name('permohonan.detail');

    Route::get('/berkas/{id}', [BerkasController::class, 'show']);
});

/*
|--------------------------------------------------------------------------|
| ADMIN (LOGIN + ROLE ADMIN)
|--------------------------------------------------------------------------|
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard']);

    // user management
    Route::get('/users', [AdminController::class, 'users']);
    Route::put('/approve/{id}', [AdminController::class, 'approveUser']);
    Route::delete('/reject/{id}', [AdminController::class, 'rejectUser']);

    // verifikasi admin
    Route::get('/verifadmin', [AdminController::class, 'verifAdmin'])->name('admin.verifikasi');
    
    Route::get('/identitas/{id}', [AdminController::class, 'identitas'])->name('admin.identitas');
    // verifikasi actions (approve/reject) via POST
    Route::post('/verifadmin/{id}/approve', [AdminController::class, 'approveUser'])->name('verifadmin.approve');

    Route::post('/verifadmin/{id}/reject', [AdminController::class, 'rejectUser'])->name('verifadmin.reject');

    // ADMIN PERMOHONAN
    Route::get('/permoadmin', [PengajuanController::class, 'indexAdmin'])->name('permoadmin.permohonan');
    Route::get('/permoadmin/{id}', [PengajuanController::class, 'showAdmin'])->name('permoadmin.detail');

    // update status permohonan admin
    Route::post('/permoadmin/{id}/status', [AdminController::class, 'updateStatus'])->name('permoadmin.updateStatus');

    // serve user berkas (preview & download) through controller to avoid direct public file access issues
    Route::get('/berkas/user/{id}', [AdminController::class, 'viewBerkas'])->name('admin.berkas.view');
    Route::get('/berkas/user/{id}/download', [AdminController::class, 'downloadBerkas'])->name('admin.berkas.download');

    // serve permohonan berkas (attached to a pengajuan)
    Route::get('/berkas/permohonan/{id}', [AdminController::class, 'viewBerkasPengajuan'])->name('admin.berkas.permohonan.view');
    Route::get('/berkas/permohonan/{id}/download', [AdminController::class, 'downloadBerkasPengajuan'])->name('admin.berkas.permohonan.download');
});