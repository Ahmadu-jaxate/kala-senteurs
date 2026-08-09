<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// Page d'accueil
Route::get('/', function () {
    $products = \App\Models\Product::where('actif', true)->latest()->take(6)->get();
    $categories = \App\Models\Category::all();
    return view('welcome', compact('products', 'categories'));
})->name('home');

// Dashboard Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Catalogue
Route::get('/catalogue', [ProductController::class, 'index'])->name('products.index');
Route::get('/produit/{slug}', [ProductController::class, 'show'])->name('products.show');

// Panier
Route::get('/panier', [CartController::class, 'index'])->name('cart.index');
Route::post('/panier/ajouter/{id}', [CartController::class, 'add'])->name('cart.add');
Route::put('/panier/modifier/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/panier/supprimer/{id}', [CartController::class, 'remove'])->name('cart.remove');

// Commandes
Route::middleware('auth')->group(function () {
    Route::get('/commande', [OrderController::class, 'checkout'])->name('orders.checkout');
    Route::post('/commande', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/commande/confirmation/{id}', [OrderController::class, 'confirmation'])->name('orders.confirmation');
    Route::get('/mes-commandes', [OrderController::class, 'index'])->name('orders.index');
});

// Admin
Route::middleware(['auth','admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () { return view('admin.dashboard'); })->name('dashboard');
    Route::resource('produits', AdminProductController::class)->parameters(['produits' => 'produit']);
    Route::resource('commandes', AdminOrderController::class)->parameters(['commandes' => 'commande']);
    Route::resource('comptes', AdminUserController::class)->parameters(['comptes' => 'user'])->except(['show']);
});

require __DIR__.'/auth.php';