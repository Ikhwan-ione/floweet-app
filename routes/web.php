<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\NeedController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// RUTE PUBLIK
Route::get('/', function () {
    return view('welcome');
});

Route::get('/features', [FeatureController::class, 'index'])->name('features.index');
Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');


// RUTE PENGGUNA YANG SUDAH LOGIN
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute CRUD aplikasi
    Route::resource('transactions', TransactionController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('products', ProductController::class);
    // Route::resource('needs', NeedController::class);

    Route::post('/products/{product}/add-stock', [ProductController::class, 'addStock'])->name('products.addStock');
    Route::get('/api/dashboard-data', [DashboardController::class, 'fetchDashboardData'])->name('dashboard.data');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/download', [ReportController::class, 'downloadPDF'])->name('reports.download');

});

require __DIR__.'/auth.php';
