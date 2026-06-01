<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JaketController;

Route::get('/', function () {
    return redirect()->route('jaket.index');
});

Route::resource('jaket', JaketController::class);