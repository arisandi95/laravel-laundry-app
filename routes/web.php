<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LaundryServiceController;
use App\Http\Controllers\LaundryOrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('home');
    }

    return redirect()->route('login');
});

Route::get('/login', [\App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [\App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->middleware('auth');
Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm']);
Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/orders', [\App\Http\Controllers\HomeController::class, 'orders'])->name('orders.index');
    Route::get('/customers', [\App\Http\Controllers\HomeController::class, 'customers'])->name('customers.ui.index');
    Route::get('/services', [\App\Http\Controllers\HomeController::class, 'services'])->name('services.ui.index');
    Route::get('/users', [\App\Http\Controllers\HomeController::class, 'users'])->name('users.ui.index');
});

Route::middleware(['auth'])->prefix('api')->group(function () {
    Route::apiResource('customers', CustomerController::class);
    Route::apiResource('services', LaundryServiceController::class);
    Route::apiResource('orders', LaundryOrderController::class);
    Route::apiResource('users', UserController::class);
    Route::post('orders/{orderId}/payments', [PaymentController::class, 'store']);
    Route::get('orders/{orderId}/payment', [PaymentController::class, 'show']);
    Route::patch('orders/{id}/status', [LaundryOrderController::class, 'updateStatus']);
});