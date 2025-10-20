<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\FineController;

/*
|--------------------------------------------------------------------------
| Guest Routes (Auth)
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| Protected Routes (Authenticated Users)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (semua user login)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Admin Area
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')->middleware('role:admin')->group(function () {
        // Buku
        Route::resource('books', BookController::class);

        // Kategori
        Route::resource('categories', CategoryController::class);

        // Anggota
        Route::resource('members', MemberController::class);

        // Denda
        Route::resource('fines', FineController::class)->only(['index', 'show', 'update']);

        // Antrian
        Route::resource('queues', QueueController::class)->only(['index', 'destroy']);

        // Manajemen user (role, status, pencarian)
        Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
    });

    /*
    |--------------------------------------------------------------------------
    | Member Area (Anggota)
    |--------------------------------------------------------------------------
    */
    Route::prefix('members')->middleware('role:member')->group(function () {
        Route::get('/', [MemberController::class, 'index'])->name('members.index');
        Route::get('/create', [MemberController::class, 'create'])->name('members.create');
        Route::post('/', [MemberController::class, 'store'])->name('members.store');
        Route::get('/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
        Route::put('/{member}', [MemberController::class, 'update'])->name('members.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Borrowings (Peminjaman Buku)
    |--------------------------------------------------------------------------
    */
    Route::resource('borrowings', BorrowingController::class);
    Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
        ->name('borrowings.return');

    // Untuk anggota: lihat peminjaman pribadi
    Route::get('/my-borrowings', [BorrowingController::class, 'myBorrowings'])
        ->name('my-borrowings');
});
