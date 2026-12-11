<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\DistributeurController;
use App\Http\Controllers\GestionDistributeursController;
use App\Http\Controllers\HistoriqueController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;



Route::redirect('/', '/connexion');

Route::inertia('/connexion', 'auth/Connexion')->name('login');
Route::inertia('/inscription', 'auth/Inscription');

Route::post('/connexion', [AuthController::class, 'connexion']);
Route::post('/inscription', [AuthController::class, 'inscription']);
Route::post('/deconnexion', [AuthController::class, 'deconnexion']);

Route::middleware(['auth', 'role:distributeur'])->prefix('distributeur')->group(function () {
    Route::get('/accueil', [DistributeurController::class, 'accueil']);
    Route::get('/depot', [DistributeurController::class, 'depot']);
    Route::post('/depot', [DistributeurController::class, 'enregistrerDepot']);
    Route::get('/historique', [HistoriqueController::class, 'index']);
});

Route::middleware(['auth', 'role:client'])->prefix('client')->group(function () {
    Route::get('/accueil', [ClientController::class, 'accueil']);
    Route::get('/transfert', [ClientController::class, 'transfert']);
    Route::post('/transfert', [ClientController::class, 'enregistrerTransfert']);
    Route::get('/historique', [HistoriqueController::class, 'index']);
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/accueil', [AdminController::class, 'accueil']);
    Route::get('/historique', [HistoriqueController::class, 'index']);
});

Route::middleware(['auth', 'role:admin,distributeur'])->group(function () {
    Route::get('/distributeurs', [GestionDistributeursController::class, 'index']);
    Route::post('/distributeurs', [GestionDistributeursController::class, 'creer']);
    Route::post('/distributeurs/{distributeur}/envoyer', [GestionDistributeursController::class, 'envoyer']);
    Route::get('/demandes', [DemandeController::class, 'index']);
    Route::post('/demandes/{demande}/accepter', [DemandeController::class, 'accepter']);
});

Route::middleware(['auth', 'role:distributeur'])->group(function () {
    Route::post('/demandes', [DemandeController::class, 'store']);
});


Route::middleware(['auth', 'role:client,distributeur'])->group(function () {
    Route::get('/mon-qr', [QrController::class, 'afficher']);
    Route::post('/qr/resoudre', [QrController::class, 'resoudre'])->middleware('throttle:20,1');
});
