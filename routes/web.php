<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculoController;

Route::get('/', function () {
    return 'Sistema ParkingExpress funcionando correctamente';
});

Route::resource('vehiculos', VehiculoController::class);
