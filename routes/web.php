<?php

use App\Http\Controllers\TentangKamiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/tentang-kami',[TentangKamiController::class, 'tampil']);
