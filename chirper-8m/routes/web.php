<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuloController;
use App\Models\Bulo;

Route::get('/', [BuloController::class, 'index']);
  