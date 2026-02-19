<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductMovementController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\UserPermissionController;

// Route de test publique
Route::get('/test', function () {
    return response()->json([
        'message' => 'API fonctionne correctement !',
        'status' => 'success',
        'timestamp' => now()->toDateTimeString(),
    ]);
});

// Routes d'authentification publiques (limitation de débit anti-bruteforce / spam)
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Routes protégées par authentification
Route::middleware('auth:sanctum')->group(function () {
    // Authentification
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Utilisateurs (liste et détail réservés à admin et manager)
    Route::get('/users', [UserController::class, 'index'])->middleware('role:admin,manager');
    Route::get('/users/{id}', [UserController::class, 'show'])->middleware('role:admin,manager');
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

    // Produits : index et show pour tous ; create/update/delete pour admin et manager uniquement
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'store'])->middleware('role:admin,manager');
    Route::put('/products/{id}', [ProductController::class, 'update'])->middleware('role:admin,manager');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->middleware('role:admin,manager');

    // Catégories : réservé à admin et manager (facturier n'a pas accès)
    Route::get('/categories', [CategoryController::class, 'index'])->middleware('role:admin,manager');
    Route::post('/categories', [CategoryController::class, 'store'])->middleware('role:admin,manager');
    Route::get('/categories/{id}', [CategoryController::class, 'show'])->middleware('role:admin,manager');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->middleware('role:admin,manager');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->middleware('role:admin,manager');

    // Clients : tous les rôles (admin, manager, facturier)
    Route::apiResource('clients', ClientController::class);

    // Mouvements de produits : admin et manager uniquement (facturier fait les ventes via sales)
    Route::get('/product-movements', [ProductMovementController::class, 'index'])->middleware('role:admin,manager');
    Route::post('/product-movements', [ProductMovementController::class, 'store'])->middleware('role:admin,manager');
    Route::get('/product-movements/{id}', [ProductMovementController::class, 'show'])->middleware('role:admin,manager');
    Route::put('/product-movements/{id}', [ProductMovementController::class, 'update'])->middleware('role:admin,manager');
    Route::delete('/product-movements/{id}', [ProductMovementController::class, 'destroy'])->middleware('role:admin,manager');

    // Ventes : tous les rôles (suppression désactivée : on ne peut jamais supprimer une vente)
    Route::apiResource('sales', SaleController::class)->except(['destroy']);

    // Invitations : admin et manager uniquement
    Route::get('/invitations', [InvitationController::class, 'index'])->middleware('role:admin,manager');
    Route::post('/invitations', [InvitationController::class, 'store'])->middleware('role:admin,manager');
    Route::delete('/invitations/{id}', [InvitationController::class, 'destroy'])->middleware('role:admin,manager');

    // Permissions : admin uniquement
    Route::get('/users/{userId}/permissions', [UserPermissionController::class, 'show'])->middleware('role:admin');
    Route::put('/users/{userId}/permissions', [UserPermissionController::class, 'update'])->middleware('role:admin');

    // Paiement Mobile Money (PayGateGlobal)
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::post('/payments/init', [PaymentController::class, 'init']);
    Route::get('/payments/check', [PaymentController::class, 'check']);
    Route::get('/payments/pending', [PaymentController::class, 'pending']);
    Route::post('/payments/submit', [PaymentController::class, 'submit']);
    Route::post('/payments/{transactionId}/confirm', [PaymentController::class, 'confirm'])->middleware('role:admin,manager');
});

// Route publique pour vérifier une invitation
Route::get('/invitations/verify/{token}', [InvitationController::class, 'verify']);

// CinetPay webhook (notify_url) : doit accepter GET et POST, pas d'auth
Route::get('/payments/notify', [PaymentController::class, 'notify']);
Route::post('/payments/notify', [PaymentController::class, 'notify']);
