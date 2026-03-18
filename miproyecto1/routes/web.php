<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SumaController;
use App\Http\Controllers\SuperheroController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/start', function () {
    return view('index');
});

Route::get('/suma', [SumaController::class, 'mostrar'])->name('suma');

Route::post('/suma', [SumaController::class, 'sumar'])->name('sumar');

Route::get('/suma', function () {
    return view('suma');
});

Route::get('/superheroes', [SuperheroController::class, 'index']);

