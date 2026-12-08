
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KatalogController;
use Illuminate\Support\Facades\Route;

// ===============================
// AUTHENTICATION
// ===============================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ===============================
// DASHBOARD & PROFILE
// ===============================

Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'show'])
        ->name('profil');

    Route::post('/profil/password', [ProfileController::class, 'updatePassword'])
        ->name('profil.password');


    // ===============================
    // ADMIN & PETUGAS
    // ===============================

    Route::resource('books', BookController::class);

    Route::resource('members', MemberController::class);

    Route::get('/loans/report', [LoanController::class, 'report'])
        ->name('loans.report');

    Route::resource('loans', LoanController::class);

    Route::patch('/loans/{id}/kembalikan', [LoanController::class, 'kembalikan'])
        ->name('loans.kembalikan');


    // ===============================
    // ADMIN ONLY
    // ===============================

    Route::middleware(['admin'])->group(function () {

        Route::resource('categories', CategoryController::class)
            ->except(['show']);

    });

});


// ===============================
// USER
// ===============================

Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {

    // Katalog Buku
    Route::get('/katalog', [KatalogController::class, 'index'])
        ->name('katalog');

    // Peminjaman User
    Route::get('/peminjaman', [LoanController::class, 'index'])
        ->name('loans');

});
