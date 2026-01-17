<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;   
use App\Http\Controllers\RegistrationController;   
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

// Auth View Routes (Custom paths)
Route::middleware('guest')->group(function () {
    Route::get('/signin', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/signin', [AuthenticatedSessionController::class, 'store']);
    
    Route::get('/signup', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/signup', [RegisteredUserController::class, 'store']);
});

// Public Routes
Route::get('/',[EventController::class, 'index'])->name('home');
Route::get('/home-2', [EventController::class, 'home2'])->name('home2');
Route::get('/home-3', [EventController::class, 'home3'])->name('home3');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

// Protected Routes
Route::middleware(['auth'])->group(function () {

    // Espace Administrateur
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [RegistrationController::class, 'index'])->name('dashboard');

        // Events CRUD
        // Route::get('/events', [EventController::class, 'index'])->name('events');
        // Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        // Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::get('/events', [EventController::class, 'index'])->name('events');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{id}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{id}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{id}', [EventController::class, 'destroy'])->name('events.destroy');

        // Categories CRUD
        // Route::get('/categories', [CategorieController::class, 'index'])->name('categories');
        // Route::get('/categories/{category}/edit', [CategorieController::class, 'edit'])->name('categories.edit');

        // Categories CRUD
        Route::get('/categories', [CategorieController::class, 'index'])->name('categories');
        Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}/edit', [CategorieController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}', [CategorieController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{id}', [CategorieController::class, 'destroy'])->name('categories.destroy');

        // Registrations
        Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');

    });

    // Espace Utilisateur
    Route::middleware(['role:user'])->group(function () {


        Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::post('/registrations', [RegistrationController::class, 'store'])->name('registrations.store');
        Route::delete('/registrations/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');
        
        Route::prefix("/profile")->group(function () {
            Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
            Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
        });
    });
});


require __DIR__.'/auth.php';
