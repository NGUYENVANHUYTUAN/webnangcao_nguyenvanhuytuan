<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/demo-at06', function () {
    return view('demo_at06');
});

Route::get('/demo-at06-menu', function () {
    return view('demo_at06_menu');
});

// Restaurant Năng Cao
use App\Http\Controllers\RestaurantController;
Route::get('/restaurant/menu', [RestaurantController::class, 'index']);
Route::get('/restaurant/create', [RestaurantController::class, 'create']);
Route::get('/restaurant/manage', [RestaurantController::class, 'manage']);
Route::post('/restaurant/store', [RestaurantController::class, 'store']);
Route::get('/restaurant/detail/{id}', [RestaurantController::class, 'show']);
Route::get('/restaurant/edit/{id}', [RestaurantController::class, 'edit']);
Route::put('/restaurant/update/{id}', [RestaurantController::class, 'update']);
Route::delete('/restaurant/delete/{id}', [RestaurantController::class, 'destroy']);

Route::resource('cars', CarController::class);