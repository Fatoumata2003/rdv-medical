<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RendezvousWebController;
use App\Http\Controllers\Auth\AuthController;


// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    Route::get('/', [HomeController::class, 'accueil'])->name('home');

    Route::get('/rendezvous/statistiques', [RendezvousWebController::class, 'statistiques'])
        ->middleware('auth')
        ->name('rendezvous.statistiques');

    Route::get('/notifications', function () {
        return view('notifications.index');
    })->middleware('auth')->name('notifications.index');

    Route::get('/messages-ia', function () {
        return view('messages-ia.index');
    })->middleware('auth')->name('messages-ia.index');


    // Rendez-vous : patient
    Route::get('/rendezvous', [RendezvousWebController::class, 'index'])->name('rendezvous.index');
    Route::get('/rendezvous/create', [RendezvousWebController::class, 'create'])->name('rendezvous.create');
    Route::post('/rendezvous', [RendezvousWebController::class, 'store'])->name('rendezvous.store');
    Route::get('/rendezvous/{id}/edit', [RendezvousWebController::class, 'edit'])->name('rendezvous.edit');
    Route::put('/rendezvous/{id}', [RendezvousWebController::class, 'update'])->name('rendezvous.update');
    Route::delete('/rendezvous/{id}', [RendezvousWebController::class, 'destroy'])->name('rendezvous.destroy');

    // Rendez-vous : médecin
    Route::post('/rendezvous/{id}/valider', [RendezvousWebController::class, 'valider'])->name('rendezvous.valider');
    Route::post('/rendezvous/{id}/refuser', [RendezvousWebController::class, 'refuser'])->name('rendezvous.refuser');
});

// Charger les routes par défaut de Laravel Breeze/Fortify
require __DIR__.'/auth.php';

// 🚀 Routes personnalisées qui écrasent celles de Breeze
Route::get('/login', fn() => view('auth.login'))->name('login'); // GET = afficher formulaire
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt'); // POST = traiter connexion

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', fn() => view('auth.register'))->name('register'); // GET = afficher formulaire
Route::post('/register', [AuthController::class, 'register'])->name('register.attempt'); // POST = traiter inscription



Route::get('/rendezvous/pdf', [RendezvousWebController::class, 'exportPdf'])->name('rendezvous.pdf');
