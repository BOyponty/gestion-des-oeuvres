<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\CartelController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Redirection de la page d'accueil
Route::get('/', function () { return redirect()->route('login'); });

// --- ROUTES D'AUTHENTIFICATION (Publiques) ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');   // <-- AJOUTÉ
Route::post('/register', [AuthController::class, 'register'])->name('register.post'); // <-- AJOUTÉ
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- ROUTES SÉCURISÉES (Uniquement pour les admins connectés) ---
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Galerie
    Route::get('/galerie', [ArtworkController::class, 'index'])->name('galerie');
    Route::post('/galerie', [ArtworkController::class, 'store'])->name('galerie.store');
    Route::put('/galerie/{artwork}', [ArtworkController::class, 'update'])->name('galerie.update');
    Route::delete('/galerie/{artwork}', [ArtworkController::class, 'destroy'])->name('galerie.destroy');

    // Cartels
    Route::get('/cartels', [CartelController::class, 'index'])->name('cartels');
    Route::post('/cartels', [CartelController::class, 'store'])->name('cartels.store');
    Route::put('/cartels/{cartel}', [CartelController::class, 'update'])->name('cartels.update');
    Route::delete('/cartels/{cartel}', [CartelController::class, 'destroy'])->name('cartels.destroy');
    Route::get('/cartels/{cartel}/pdf', [CartelController::class, 'downloadPdf'])->name('cartels.pdf');

    // Certificats
    Route::get('/certificats', [CertificateController::class, 'index'])->name('certificats');
    Route::post('/certificats', [CertificateController::class, 'store'])->name('certificats.store');
    Route::put('/certificats/{certificate}', [CertificateController::class, 'update'])->name('certificats.update');
    Route::delete('/certificats/{certificate}', [CertificateController::class, 'destroy'])->name('certificats.destroy');
    Route::get('/certificats/{certificate}/pdf', [CertificateController::class, 'downloadPdf'])->name('certificats.pdf');
    // Téléchargement groupé des cartels
Route::post('/cartels/download-selection', [CartelController::class, 'downloadSelection'])->name('cartels.downloadSelection');

// Téléchargement groupé des certificats
Route::post('/certificats/download-selection', [CertificateController::class, 'downloadSelection'])->name('certificats.downloadSelection');
Route::post('/cartels/generate-selection', [CartelController::class, 'generateSelection'])->name('cartels.generateSelection');
Route::post('/certificats/generate-selection', [CertificateController::class, 'generateSelection'])->name('certificats.generateSelection');
});
