
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\LoginController;

// Halaman Login
Route::get('/', function () {
    return view('auth.index');
})->name('login');

// Proses Login
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Admin dan Petugas bisa melihat Armada
    Route::get('/armada', [ArmadaController::class, 'index'])
        ->name('armada.index');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {

        Route::get('/armada/create', [ArmadaController::class, 'create'])
            ->name('armada.create');

        Route::post('/armada', [ArmadaController::class, 'store'])
            ->name('armada.store');

        Route::get('/armada/{id}/edit', [ArmadaController::class, 'edit'])
            ->name('armada.edit');

        Route::put('/armada/{id}', [ArmadaController::class, 'update'])
            ->name('armada.update');

        Route::delete('/armada/{id}', [ArmadaController::class, 'destroy'])
            ->name('armada.destroy');
    });
});
