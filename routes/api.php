<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/categories', [CategoryController::class, 'index']);
Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/verifyCode', 'verifyCode');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'show']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::controller(TransactionController::class)->group(function () {
        Route::post('/transactions', 'store');
        Route::get('/transactions', 'index');
        Route::post('/transactions/{id}', 'update');
        Route::delete('/transactions/{id}', 'destroy');
    });
    Route::controller(BudgetController::class)->group(function () {
        Route::post('/budgets', 'store');
        Route::get('/budgets', 'index');
        Route::post('/budgets/{id}', 'update');
        Route::delete('budgets/{id}', 'destroy');
    });
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
});