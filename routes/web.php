<?php

use App\Http\Controllers\MarcheController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('marches.index');
});

Route::resource('marches', MarcheController::class);
