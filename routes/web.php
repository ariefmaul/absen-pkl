<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});
// routes/web.php

use App\Http\Controllers\Auth\LoginController;

// Halaman Login
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');

// Proses Login
Route::post('/login', [LoginController::class, 'login']);

// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // Admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard')
        ->middleware('role:admin');

    // Siswa
    Route::get('/siswa/absen', [SiswaController::class, 'absen'])
        ->name('siswa.absen')
        ->middleware('role:siswa');
});
