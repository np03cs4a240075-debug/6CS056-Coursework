
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Student
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'student'])->name('dashboard');

        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::post('/events/{event}/register', [EventController::class, 'register'])->name('events.register');
        Route::delete('/events/{event}/cancel', [EventController::class, 'cancelRegistration'])->name('events.cancel');

        Route::get('/clubs', [ClubController::class, 'index'])->name('clubs.index');
        Route::post('/clubs/{club}/join', [ClubController::class, 'join'])->name('clubs.join');
        Route::delete('/clubs/{club}/leave', [ClubController::class, 'leave'])->name('clubs.leave');
    });

    // Organizer
    Route::middleware('role:organizer')->prefix('organizer')->name('organizer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'organizer'])->name('dashboard');

        Route::get('/events', [EventController::class, 'organizerIndex'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [EventController::class, 'destroy'])->name('events.destroy');
    });

    // Admin
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

        Route::get('/clubs', [AdminController::class, 'clubs'])->name('clubs.index');
        Route::post('/clubs', [AdminController::class, 'storeClub'])->name('clubs.store');
        Route::delete('/clubs/{club}', [AdminController::class, 'deleteClub'])->name('clubs.delete');

        Route::get('/events', [AdminController::class, 'events'])->name('events.index');
        Route::delete('/events/{event}', [AdminController::class, 'deleteEvent'])->name('events.delete');
    });
});
