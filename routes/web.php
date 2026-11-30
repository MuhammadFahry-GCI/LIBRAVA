<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalog');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::get('/my-loans', [LoanController::class, 'memberHistory'])->name('loans.history');
    Route::get('/my-loans/{loan}/receipt', [LoanController::class, 'receipt'])->name('loans.member-receipt');

    Route::middleware('admin')->group(function (): void {
        Route::resource('books', BookController::class);
        Route::post('/categories', [BookController::class, 'storeCategory'])->name('categories.store');
        Route::delete('/categories/{category}', [BookController::class, 'destroyCategory'])->name('categories.destroy');
        Route::resource('members', MemberController::class);
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::get('/loans/{loan}/receipt', [LoanController::class, 'receipt'])->name('loans.receipt');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });
});
