<?php

use App\Http\Controllers\ProgramController;
use Illuminate\Support\Facades\Route;

Route::get('', fn() => to_route('programs.index') );

Route::resource('programmes', ProgramController::class)
	->parameter('programmes', 'program')
	->names('programs');