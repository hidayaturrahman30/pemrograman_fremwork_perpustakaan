<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Member\CatalogController;
use App\Http\Controllers\Member\HistoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        return $request->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('member.catalog');
    })->name('dashboard');
    Route::middleware('role:member')->group(function () {
        Route::get('/catalog', [CatalogController::class, 'index'])->name('member.catalog');
        Route::get('/catalog/{book}', [CatalogController::class, 'show'])
            ->name('member.catalog.show');
        Route::get('/history', [HistoryController::class, 'index'])->name('member.history');
    });
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('books', BookController::class);
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'returnBook'])
            ->name('loans.return');
    });
});
require _DIR_ . '/auth.php';