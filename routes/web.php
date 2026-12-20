<?php

use App\Http\Middleware\CheckDemoSession;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
|
| These routes are accessible to users who are not logged in.
|
*/

Route::middleware('guest')->group(function () {

    // Show login page
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Process login with rate limiting
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.submit');

    Route::post('/demo', [AuthController::class, 'demo'])
        ->middleware('throttle:10,1,stockflow-demo')
        ->name('demo.login');

});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
|
| Both administrators and demo users can access these routes.
|
*/

Route::middleware(['auth', CheckDemoSession::class])->group(function () {

    // Redirect homepage to dashboard
    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // View products
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    // View transaction history
    Route::get('/transactions', [StockMovementController::class, 'index'])
        ->name('stock.history');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    /*
    |--------------------------------------------------------------------------
    | Administrator-Only Routes
    |--------------------------------------------------------------------------
    |
    | Only users who pass the manage-inventory Gate can access these routes.
    |
    */

    Route::middleware('can:manage-inventory')->group(function () {

        // Show add-product form
        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        // Store new product
        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        // Show edit-product form
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        // Update product
        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');

        // Delete product
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy');

        // Show Stock In/Out form
        Route::get('/stock/create', [StockMovementController::class, 'create'])
            ->name('stock.create');

        // Process Stock In/Out
        Route::post('/stock', [StockMovementController::class, 'store'])
            ->name('stock.store');

    });

});