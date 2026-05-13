<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExportController;

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('orders', OrderController::class);

    Route::resource('users', UserController::class);

    Route::resource('categories', CategoryController::class);

    /*
    |--------------------------------------------------------------------------
    | EXPORT ROUTES
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/export/pdf', [ExportController::class, 'exportPDF'])
        ->name('admin.export.pdf');

    Route::get('/admin/export/csv', [ExportController::class, 'exportCSV'])
        ->name('admin.export.csv');
});

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('products', ProductController::class);

    Route::post('/products/{product}/restock', [ProductController::class, 'restock'])
        ->name('products.restock');

    Route::post('/products/{id}/buy', [ProductController::class, 'buy'])
        ->name('products.buy');

    Route::get('/products/analyze', [ProductController::class, 'analyze'])
        ->name('products.analyze');

    /*
    |--------------------------------------------------------------------------
    | SALES REPORT
    |--------------------------------------------------------------------------
    */
    Route::get('/sales', [ProductController::class, 'sales'])
        ->name('sales.index');
});

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

require __DIR__.'/auth.php';