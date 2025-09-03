<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\StudentController;

// Home routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

// Student routes (no authentication required)
Route::prefix('student')->name('student.')->group(function () {
    Route::get('/', [StudentController::class, 'index'])->name('index');
    Route::post('/select-classroom', [StudentController::class, 'selectClassroom'])->name('select-classroom');
    Route::get('/games', [StudentController::class, 'games'])->name('games');
    Route::get('/game/{game}/play', [StudentController::class, 'playGame'])->name('play-game');
    Route::post('/game/{game}/submit', [StudentController::class, 'submitGame'])->name('submit-game');
    Route::get('/results', [StudentController::class, 'results'])->name('results');
    Route::post('/logout', [StudentController::class, 'logout'])->name('logout');
});

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('dashboard');

    // User management
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Classroom management
    Route::get('/classrooms', [AdminController::class, 'classrooms'])->name('classrooms.index');
    Route::get('/classrooms/create', [AdminController::class, 'createClassroom'])->name('classrooms.create');
    Route::post('/classrooms', [AdminController::class, 'storeClassroom'])->name('classrooms.store');
    Route::get('/classrooms/{classroom}/edit', [AdminController::class, 'editClassroom'])->name('classrooms.edit');
    Route::put('/classrooms/{classroom}', [AdminController::class, 'updateClassroom'])->name('classrooms.update');
    Route::delete('/classrooms/{classroom}', [AdminController::class, 'deleteClassroom'])->name('classrooms.delete');

    // Results management
    Route::get('/results', [AdminController::class, 'results'])->name('results');
});

// Guru routes
Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'guruDashboard'])->name('dashboard');

    // Material management
    Route::get('/materials', [GuruController::class, 'materials'])->name('materials.index');
    Route::get('/materials/create', [GuruController::class, 'createMaterial'])->name('materials.create');
    Route::post('/materials', [GuruController::class, 'storeMaterial'])->name('materials.store');
    Route::get('/materials/{material}/edit', [GuruController::class, 'editMaterial'])->name('materials.edit');
    Route::put('/materials/{material}', [GuruController::class, 'updateMaterial'])->name('materials.update');
    Route::delete('/materials/{material}', [GuruController::class, 'deleteMaterial'])->name('materials.delete');

    // Question management
    Route::get('/questions', [GuruController::class, 'questions'])->name('questions.index');
    Route::get('/questions/create', [GuruController::class, 'createQuestion'])->name('questions.create');
    Route::post('/questions', [GuruController::class, 'storeQuestion'])->name('questions.store');
    Route::get('/questions/{question}/edit', [GuruController::class, 'editQuestion'])->name('questions.edit');
    Route::put('/questions/{question}', [GuruController::class, 'updateQuestion'])->name('questions.update');
    Route::delete('/questions/{question}', [GuruController::class, 'deleteQuestion'])->name('questions.delete');

    // Game management
    Route::get('/games', [GuruController::class, 'games'])->name('games.index');
    Route::get('/games/create', [GuruController::class, 'createGame'])->name('games.create');
    Route::post('/games', [GuruController::class, 'storeGame'])->name('games.store');
    Route::get('/games/{game}/edit', [GuruController::class, 'editGame'])->name('games.edit');
    Route::put('/games/{game}', [GuruController::class, 'updateGame'])->name('games.update');
    Route::delete('/games/{game}', [GuruController::class, 'deleteGame'])->name('games.delete');
    Route::post('/games/{game}/publish', [GuruController::class, 'publishGame'])->name('games.publish');

    // Results
    Route::get('/results', [GuruController::class, 'results'])->name('results.index');
});
