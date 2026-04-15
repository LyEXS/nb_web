<?php

use App\Http\Controllers\AdminRequestController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\ImmobilierController;
use App\Http\Controllers\InformatiqueController;
use App\Http\Controllers\OtherController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisaController;

Route::get('/', function () {
    return view('landing');
})->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
    Route::get('/auth/google/complete', [AuthController::class, 'showGoogleCompleteForm'])->name('google.complete.form');
    Route::post('/auth/google/complete', [AuthController::class, 'completeGoogleRegister'])->name('google.complete.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/mes-demandes', [ClientDashboardController::class, 'index'])->name('client.demandes');
    Route::get('/visas', [VisaController::class, 'index'])->name('visas.index');
    Route::get('/visas/create', [VisaController::class, 'create'])->name('visas.create');
    Route::post('/visas', [VisaController::class, 'store'])->name('visas.store');
    Route::get('/visas/{visa}', [VisaController::class, 'show'])->name('visas.show');

    Route::get('/immobiliers', [ImmobilierController::class, 'index'])->name('immobiliers.index');
    Route::get('/immobiliers/create', [ImmobilierController::class, 'create'])->name('immobiliers.create');
    Route::post('/immobiliers', [ImmobilierController::class, 'store'])->name('immobiliers.store');
    Route::get('/immobiliers/{immobilier}', [ImmobilierController::class, 'show'])->name('immobiliers.show');

    Route::get('/informatiques', [InformatiqueController::class, 'index'])->name('informatiques.index');
    Route::get('/informatiques/create', [InformatiqueController::class, 'create'])->name('informatiques.create');
    Route::post('/informatiques', [InformatiqueController::class, 'store'])->name('informatiques.store');
    Route::get('/informatiques/{informatique}', [InformatiqueController::class, 'show'])->name('informatiques.show');

    Route::get('/others', [OtherController::class, 'index'])->name('others.index');
    Route::get('/others/create', [OtherController::class, 'create'])->name('others.create');
    Route::post('/others', [OtherController::class, 'store'])->name('others.store');
    Route::get('/others/{other}', [OtherController::class, 'show'])->name('others.show');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminRequestController::class, 'dashboard'])->name('dashboard');
    Route::get('/visas', [AdminRequestController::class, 'visas'])->name('visas');
    Route::get('/visas/{id}', [AdminRequestController::class, 'showVisa'])->name('visas.show');
    Route::patch('/visas/{id}/status', [AdminRequestController::class, 'updateVisaStatus'])->name('visas.status');

    Route::get('/immobilier', [AdminRequestController::class, 'immobilier'])->name('immobilier');
    Route::get('/immobilier/{id}', [AdminRequestController::class, 'showImmobilier'])->name('immobilier.show');
    Route::patch('/immobilier/{id}/status', [AdminRequestController::class, 'updateImmobilierStatus'])->name('immobilier.status');

    Route::get('/informatique', [AdminRequestController::class, 'informatique'])->name('informatique');
    Route::get('/informatique/{id}', [AdminRequestController::class, 'showInformatique'])->name('informatique.show');
    Route::patch('/informatique/{id}/status', [AdminRequestController::class, 'updateInformatiqueStatus'])->name('informatique.status');

    Route::get('/autres', [AdminRequestController::class, 'others'])->name('others');
    Route::get('/autres/{id}', [AdminRequestController::class, 'showOther'])->name('others.show');
    Route::patch('/autres/{id}/status', [AdminRequestController::class, 'updateOtherStatus'])->name('others.status');
});
