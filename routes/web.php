<?php

use App\Http\Controllers\{ChurchController, ProgramController};
use Illuminate\Support\Facades\Route;

Route::get('', fn() => to_route('programs.index'));

Route::resource('programmes', ProgramController::class)
	->parameter('programmes', 'program')
	->names('programs');


Route::resource('eglises', ChurchController::class)
	->parameter('eglieses', 'church')
	->names('churches');