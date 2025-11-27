<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EconomicNewsController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/NewsEconomics', [EconomicNewsController::class, 'busca']);
Route::get('/api/noticias', [EconomicNewsController::class, 'getCotacao']);
