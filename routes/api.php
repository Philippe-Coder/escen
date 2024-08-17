<?php

use App\Http\Controllers\Api\{
	ActivityApiController,
	ChurchApiController,
	TrajetApiController,
	UserApiController,
	VehicleApiController
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
	return $request->user();
});

Route::get('churches', ChurchApiController::class);

Route::controller(UserApiController::class)->prefix('users')->group(function () {
	Route::post('register', 'register');
	Route::post('login', 'login');
});

Route::middleware('auth:sanctum')->group(function () {
	Route::controller(ActivityApiController::class)->prefix('activities')->group(function () {
		Route::get('', 'index');
	});

	Route::controller(VehicleApiController::class)->prefix('vehicles')->group(function () {
		Route::post('store', 'store');  
		Route::get('index', 'index');   
	});

	Route::controller(TrajetApiController::class)->prefix('trajets')->group(function () {
		Route::post('', 'store');
	});
});



