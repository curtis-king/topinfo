<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\projectController;
use App\Http\Controllers\partenaireController;
use App\Http\Controllers\services;
use App\Http\Controllers\actuality;
use App\Http\Controllers\GalerieController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\ClientSfecController;
use App\Http\Controllers\StatsController;
use App\Http\Middleware\CountPageView;
use Illuminate\Support\Facades\Route;

Route::middleware(CountPageView::class)->group(function () {
    Route::get('/', [PageController::class, 'index']);
    Route::get('/sfec', [PageController::class, 'sfec'])->name('sfec');
});

// Actions des visiteurs (clic téléphone, demande d'audit…) envoyées par le site public
Route::post('/stats/event', [StatsController::class, 'event'])
    ->middleware('throttle:30,1')
    ->name('stats.event');

// Back-office : réservé aux administrateurs (rôles Spatie, voir RoleSeeder)
$admin = ['auth', 'role:admin|super-admin'];

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware([...$admin, 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware($admin)->group(function () {
    Route::resource('projects', projectController::class);
    Route::resource('partenaires', partenaireController::class);
    Route::resource('services', services::class);
    Route::resource('actuality', actuality::class);
    Route::get('actuality/{id}/images', [actuality::class, 'images_actuality'])->name('actuality.images');
    Route::resource('galerie', GalerieController::class)->except(['show']);
    Route::resource('videos', VideoController::class)->except(['show']);
    Route::resource('clients-sfec', ClientSfecController::class)->except(['show']);
    Route::get('statistiques', [StatsController::class, 'index'])->name('stats.index');
});

require __DIR__.'/auth.php';
