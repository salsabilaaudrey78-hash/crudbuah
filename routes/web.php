<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\FruitController;

Route::get('/', function () {
    return redirect()->route('fruits.index');
});

Route::resource('fruits', FruitController::class);
