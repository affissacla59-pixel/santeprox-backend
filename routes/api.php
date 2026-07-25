<?php

use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CentreSanteController;
use App\Http\Controllers\Api\MedicamentController;
use App\Http\Controllers\Api\PharmacieController;
use App\Http\Controllers\Api\RendezVousController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Point 2 : vérification email (le lien signé pointe ici)
Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verify'])
    ->middleware(['auth:sanctum', 'signed'])
    ->name('verification.verify');

Route::get('/pharmacies', [PharmacieController::class, 'index']);
Route::get('/pharmacies/de-garde', [PharmacieController::class, 'deGarde']);
Route::get('/pharmacies/{pharmacie}', [PharmacieController::class, 'show']);

Route::get('/medicaments', [MedicamentController::class, 'index']);
Route::get('/medicaments/disponibilite', [MedicamentController::class, 'disponibilite']);

Route::get('/centres-sante', [CentreSanteController::class, 'index']);
Route::get('/centres-sante/{centreSante}', [CentreSanteController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/email/resend', [AuthController::class, 'resendVerification']);

    Route::get('/rendez-vous', [RendezVousController::class, 'index']);
    Route::post('/rendez-vous', [RendezVousController::class, 'store']);
    Route::patch('/rendez-vous/{rendezVous}/statut', [RendezVousController::class, 'updateStatut']);
    Route::patch('/rendez-vous/{rendezVous}/annuler', [RendezVousController::class, 'cancel']);
});

// Point 1 : routes pro protégées par le middleware "pro.valide"
Route::middleware(['auth:sanctum', 'pro.valide'])->group(function () {
    Route::post('/pharmacies', [PharmacieController::class, 'store']);
    Route::put('/pharmacies/{pharmacie}', [PharmacieController::class, 'update']);
    Route::patch('/pharmacies/{pharmacie}/garde', [PharmacieController::class, 'toggleGarde']);
    Route::delete('/pharmacies/{pharmacie}', [PharmacieController::class, 'destroy']);
    Route::post('/pharmacies/{pharmacie}/stock', [MedicamentController::class, 'updateStock']);
    Route::post('/medicaments', [MedicamentController::class, 'store']);

    Route::post('/centres-sante', [CentreSanteController::class, 'store']);
    Route::put('/centres-sante/{centreSante}', [CentreSanteController::class, 'update']);
    Route::post('/centres-sante/{centreSante}/medecins', [CentreSanteController::class, 'addMedecin']);
});


Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/stats', [AdminController::class, 'stats']);
    Route::get('/users', [AdminController::class, 'users']);
    Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole']);
    Route::get('/pros-en-attente', [AdminController::class, 'prosEnAttente']);
    Route::patch('/pros/{user}/valider', [AdminController::class, 'validerPro']);
    Route::get('/pharmacies', [AdminController::class, 'pharmacies']);
    Route::get('/centres-sante', [AdminController::class, 'centresSante']);
    Route::get('/rendez-vous', [AdminController::class, 'rendezVous']);

    // Nouveau : gestion directe par l'admin
    Route::post('/medicaments', [MedicamentController::class, 'store']);
    Route::post('/pharmacies', [AdminController::class, 'creerPharmacie']);
    
});