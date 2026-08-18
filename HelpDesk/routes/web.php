<?php

use App\Http\Controllers\SupportRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SupportRequestController::class, 'index']);

Route::resource('solicitudes', SupportRequestController::class)
    ->parameters(['solicitudes' => 'solicitud'])
    ->except(['show']);