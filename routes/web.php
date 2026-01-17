<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PocketController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BudgetController;
use Illuminate\Support\Facades\Route;

// Page d'accueil
Route::get('/', function () {
    return view('welcome');
});

// DASHBOARD : On utilise UNIQUEMENT le PocketController@index
// C'est lui qui envoie $pockets, $categories, $transactions et $budgets
Route::get('/dashboard', [PocketController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Routes protégées par AUTH
Route::middleware('auth')->group(function () {
    
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Portefeuilles (Pockets)
    Route::post('/pockets', [PocketController::class, 'store'])->name('pockets.store');

    // Ressources (Gère automatiquement index, create, store, show, edit, update, destroy)
    Route::resource('categories', CategoryController::class);
    Route::resource('transactions', TransactionController::class);
    Route::resource('budgets', BudgetController::class);
    Route::delete('/pockets/{pocket}', [PocketController::class, 'destroy'])->name('pockets.destroy');
});

require __DIR__.'/auth.php';