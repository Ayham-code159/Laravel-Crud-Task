<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdcutController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Route::get('/task', [TaskController::class, 'index']);
Route::get('/product',[ProdcutController::class,'index']);
Route::post('/product',[ProdcutController::class,'store']);
Route::get('/product/{product}',[ProdcutController::class,'show']);
Route::put('/product/{product}',[ProdcutController::class,'update']);
Route::delete('/product/{product}',[ProdcutController::class,'destroy']);


