<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\StatistiqueController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Routes accessibles sans authentification

Route::middleware('guest')->group(function () {

    Route::get('/inscription', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/inscription', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/connexion', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/connexion', [AuthController::class, 'login'])
        ->name('login.store')
        ->middleware('throttle:6,1');
});

// Routes protégées par authentification

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('categories', CategorieController::class)
        ->except(['show']);

    Route::resource('transactions', TransactionController::class)
        ->except(['show']);

    Route::get('/budgets', [BudgetController::class, 'index'])
        ->name('budgets.index');

    Route::post('/budgets', [BudgetController::class, 'store'])
        ->name('budgets.store');

    Route::get('/statistiques', [StatistiqueController::class, 'index'])
        ->name('statistiques.index');

    Route::post('/deconnexion', [AuthController::class, 'logout'])
        ->name('logout');
});
