<?php
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/tikets');
});

Route::resource('tikets', TiketController::class);