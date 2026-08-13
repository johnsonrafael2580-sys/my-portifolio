<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

$sectionPages = ['about', 'work', 'projects', 'resources', 'hobbies', 'skills', 'contact'];
foreach ($sectionPages as $page) {
    Route::get("/{$page}", function () use ($page) {
        $data = require resource_path('views/partials/portfolio-data.php');
        return view('pages.page', array_merge($data, [
            'section' => $page,
            'pageTitle' => ucfirst($page),
        ]));
    })->name($page);
}

// Auth routes - public
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Protected routes - only authenticated user
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
