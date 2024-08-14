<?php

use App\Http\Controllers\Api\{
	ChurchApiController,
	UserApiController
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

Route::middleware('auth:sanctum')->get('test', fn() => request()->user());