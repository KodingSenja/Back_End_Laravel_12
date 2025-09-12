<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\TentangKamiController;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/tentang-kami',[TentangKamiController::class, 'tampilAPI']);

Route::post('/products',[ProductController::class,'simpan']);
Route::get('/products',[ProductController::class,'index']);
Route::get('/products/{id}',[ProductController::class,'detail']);


Route::get('/katalog-products',[ProductController::class,'katalog']);

Route::delete('/products/{id}',[ProductController::class,'delete']);

Route::post('/products/{id}',[ProductController::class,'update']);