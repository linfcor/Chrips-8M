<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuloController;
use App\Http\Controllers\Auth\Registro;
use App\Http\Controllers\Auth\Login;
use App\Http\Controllers\Auth\Logout;


Route::get('/', [BuloController::class, 'index'])->name('home');


Route::middleware('guest')->group(function () {

 
    Route::view('/registro', 'auth.registro')->name('register');
    Route::post('/registro', Registro::class);


    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', Login::class);
});


Route::middleware('auth')->group(function () {


    Route::prefix('bulos')->group(function () {
        Route::post('/', [BuloController::class, 'store']);
        Route::get('/{bulo}/edit', [BuloController::class, 'edit']);
        Route::put('/{bulo}', [BuloController::class, 'update']);
        Route::delete('/{bulo}', [BuloController::class, 'destroy']);
    });


    Route::post('/logout', Logout::class)->name('logout');
});
