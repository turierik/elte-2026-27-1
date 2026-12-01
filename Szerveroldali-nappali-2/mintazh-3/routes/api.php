<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/pizzas', [ApiController::class, 'task1']);
Route::get('/customers/{customer}/pizzas', [ApiController::class, 'task2']);
Route::post('/pizzas', [ApiController::class, 'task3']);
Route::get('/pizzas/{pizza}/toppings', [ApiController::class, 'task4']);
