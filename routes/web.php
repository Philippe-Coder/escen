<?php

use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

Route::view('', 'base');

Route::resource('programmes', ProgramController::class)
	->parameter('programmes', 'programs')
	->names('programs');