<?php

use App\Http\Controllers\ConsultasController;

Route::get('/consultas', [ConsultasController::class, 'index']);