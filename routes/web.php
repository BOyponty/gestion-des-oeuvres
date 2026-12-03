<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArtworkController;
use App\Http\Controllers\CartelController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () { return redirect()->route('login'); });

// Authentification (Temporaire pour l'instant)
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::get('/register', function () { return view('auth.register'); })->name('register');
Route::post('/login', function () { return redirect()->route('dashboard'); })->name('login.post');
Route::post('/register', function () { return redirect()->route('login'); })->name('register.post');

// Dashboard (Nouveau : Utilise le contrôleur)
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Galerie
Route::get('/galerie', [ArtworkController::class, 'index'])->name('galerie');
Route::post('/galerie', [ArtworkController::class, 'store'])->name('galerie.store');
Route::put('/galerie/{artwork}', [ArtworkController::class, 'update'])->name('galerie.update');
Route::delete('/galerie/{artwork}', [ArtworkController::class, 'destroy'])->name('galerie.destroy');

// Cartels
Route::get('/cartels', [CartelController::class, 'index'])->name('cartels');
Route::post('/cartels', [CartelController::class, 'store'])->name('cartels.store');
Route::delete('/cartels/{cartel}', [CartelController::class, 'destroy'])->name('cartels.destroy');
Route::get('/cartels/{cartel}/pdf', [CartelController::class, 'downloadPdf'])->name('cartels.pdf');

// Certificats
Route::get('/certificats', [CertificateController::class, 'index'])->name('certificats');
Route::post('/certificats', [CertificateController::class, 'store'])->name('certificats.store');
Route::delete('/certificats/{certificate}', [CertificateController::class, 'destroy'])->name('certificats.destroy');
Route::get('/certificats/{certificate}/pdf', [CertificateController::class, 'downloadPdf'])->name('certificats.pdf');
