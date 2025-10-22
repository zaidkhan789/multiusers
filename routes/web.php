<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;



// Route::get('/', [UserController::class, 'index'])->name('index');
// Route::post('/register', [UserController::class, 'register'])->name('register.user');

// Route::get('/login', [UserController::class, 'login'])->name('login');
// Route::post('/loginprocess', [UserController::class, 'loginprocess'])->name('loginprocess.user');

// Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

// Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard')->middleware(ValidUser::class);

// Route::get('/logout', [UserController::class, 'logout'])->name('logout');









// Route::group(['prefix'], function () {

//     // Guest routes
//     Route::group(['middleware' => 'guest'], function () {
//         Route::get('/', [UserController::class, 'index'])->name('index');
//         Route::post('/register', [UserController::class, 'register'])->name('register.user');

//         Route::get('/login', [UserController::class, 'login'])->name('login');
//         Route::post('/loginprocess', [UserController::class, 'loginprocess'])->name('loginprocess.user');
//     });

//     // Authenticated routes
//     Route::group(['middleware' => 'auth'], function () {
//         Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
//         Route::get('/logout', [UserController::class, 'logout'])->name('logout');
//         Route::get('/admindashboard', [UserController::class, 'admindashboard'])->name('admindashboard');

//     });
// });




Route::middleware('guest')->group(function () {
    Route::get('/', [UserController::class, 'index'])->name('index');
    Route::get('/login', [UserController::class, 'login'])->name('login');
    Route::post('/loginprocess', [UserController::class, 'loginprocess'])->name('loginprocess.user');
    Route::post('/register', [UserController::class, 'register'])->name('register.user');
});


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/admindashboard', [UserController::class, 'admindashboard'])->name('admindashboard');
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
});

