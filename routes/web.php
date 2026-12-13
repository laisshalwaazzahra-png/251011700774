<?php
use App\Http\Controllers\{AgendaController, AuthController};
use Illuminate\Support\Facades\Route;

Route::get('/', [AgendaController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/agenda/pdf', [AgendaController::class, 'pdf'])->name('agenda.pdf');
    Route::resource('agenda', AgendaController::class)->parameters(['agenda' => 'agenda']);
});

Route::get('/cek-db', function () {
    try {
        DB::connection()->getPdo();
        return 'KONEKSI DATABASE BERHASIL';
    } catch (\Throwable $e) {
        return 'KONEKSI DATABASE GAGAL';
    }
});