<?php

use App\Http\Controllers\{ActivityController,
	AdminController,
	ChurchController,
	DepartmentController,
	ProfileController,
	ProgramController,
	SetLocaleController,
	UserController
};
use Illuminate\Support\Facades\Route;

Route::get('', fn() => to_route('login'));

Route::post('set-locale', SetLocaleController::class)->name('set-locale');

Route::middleware('set-locale')->group(function () {

	Route::get('/dashboard', function () {
		return view('dashboard');
	})->middleware(['auth', 'verified'])->name('dashboard');

	Route::middleware('auth')->group(function () {
		Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
		Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
		Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
	});

	Route::middleware('auth')->group(function () {
		Route::resource('programmes', ProgramController::class)
			->parameter('programmes', 'program')
			->names('programs');

		Route::resource('eglises', ChurchController::class)
			->parameter('eglises', 'church')
			->names('churches');

		Route::resource('activites', ActivityController::class)
			->parameter('activites', 'activity')
			->names('activities');

		Route::resource('departements', DepartmentController::class)
			->parameter('departements', 'department')
			->names('departments');

		Route::resource('stars', AdminController::class);
	});

	Route::controller(UserController::class)->prefix('utilisateurs')->name('users.')->group(function () {
		Route::get('nouvelles-demandes', '1')->name('new-accounts');
		Route::get('', '2')->name('index');
		Route::get('{user}/valider', '3')->name('validate-account-show');
		Route::post('{user}/valider', '4')->name('validate-account-store');
	});

	require __DIR__ . '/auth.php';
});
