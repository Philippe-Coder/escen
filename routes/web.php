<?php

use App\Http\Controllers\{ActivityController,
	AdminController,
	ChurchController,
	DashboardController,
	DepartmentController,
	MobileAppUserController,
	ProfileController,
	ProgramController,
	SetLocaleController,
	TrajetController,
	UserController,
	VehicleController
};
use App\Enums\LocaleEnum;
use App\Mail\AdminCreateMail;
use App\Models\Admin;
use App\Models\Trajet;
use App\Models\User;
use App\Notifications\FcmNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;


Route::get('test', function () {
//	return view('mails.base');
	/**
	 * @var Admin $admin
	 */
	($admin = Admin::query()->first());

	Mail::to($admin)->send(new AdminCreateMail(
		LocaleEnum::FR,
//		$admin->getAttribute('locale'),
		$admin->getFullName(),
		$admin->getAttribute('email'),
		Str::password(8)
	));
	return;

//	$user->notify(new AccountVerificationSuspendedNotification(Str::lower($user->locale->name)));

	$user->notify(new FcmNotification('Salut', 'Ceci est un test', 'Ceci est le contenu de ma notification'));
});

Route::get('', fn() => to_route('login'));

Route::post('set-locale', SetLocaleController::class)->name('set-locale');

Route::middleware('set-locale')->group(function () {

	Route::controller(DashboardController::class)->prefix('dashboard')->name('dashboard')->group(function () {
		Route::get('', 'index');
		Route::name(".")->group(function () {
			Route::get('trajets/{type?}', 'trajets')->name('trajets');
		});
	});

	Route::middleware('auth')->group(function () {
		Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
		Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
		Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
	});

	Route::middleware('auth')->group(function () {
		Route::resource('programmes', ProgramController::class)
			->parameter('programmes', 'program')
			->names('programs');

		Route::middleware(['admin'])->group(function () {
			Route::resource('eglises', ChurchController::class)
				->parameter('eglises', 'church')
				->names('churches');
		});

		Route::resource('activites', ActivityController::class)
			->parameter('activites', 'activity')
			->names('activities');

		Route::resource('departements', DepartmentController::class)
			->parameter('departements', 'department')
			->names('departments');

		Route::resource('stars', AdminController::class);

		Route::controller(UserController::class)->prefix('utilisateurs')->name('users.')->group(function () {
			Route::get('nouvelles-demandes', 'unverified')->name('unverified');
			Route::get('', 'verified')->name('verified');
			Route::get('{user}/valider', 'showValidation')->name('show-verification');
			Route::patch('{user}/valider', 'storeValidation')->name('store-verification');
			Route::get('{user}/details', 'show')->name('show');
			Route::get('mes-validation', 'myValidations')->name('my-verifications');
			Route::get('en-attente-de-correction', 'temporallyRejected')->name('temporally-rejected');
			Route::get('categoriquement-rejette', 'categoricallyRejected')->name('categorically-rejected');
		});

		Route::controller(VehicleController::class)->prefix('vehicles')->name('vehicles.')->group(function () {
			Route::get('nouvelles-demandes', 'unverified')->name('unverified');
			Route::get('', 'verified')->name('verified');
			Route::get('{vehicule}/valider', 'showValidation')->name('show-verification');
			Route::patch('{vehicule}/valider', 'storeValidation')->name('store-verification');
			Route::get('{vehicule}/details', 'show')->name('show');
			Route::get('mes-validation', 'myValidations')->name('my-verifications');
			Route::get('en-attente-de-correction', 'temporallyRejected')->name('temporally-rejected');
			Route::get('categoriquement-rejette', 'categoricallyRejected')->name('categorically-rejected');
		});

		Route::controller(TrajetController::class)->prefix('trajets')->name('trips.')->group(function () {
			Route::get('', 'index')->name('index');
			Route::get('{trajet}', 'show')->name('show');
			Route::get('/paginated', 'paginate')->name('paginate');
		});

		Route::get('paginate', function () {
			return response([Trajet::query()
				->with('initiator:id,lastname,firstname')
				->with('activity:id,name,date')
				->with('vehicle:id,type,brand,model')
				->withCount('reservations')
//				->whereDate('created_at', today())
				->paginate(2)]);
		})->name('paginator.test');

		Route::controller(MobileAppUserController::class)->prefix('utilisateurs-mobile')->name('app-users.')->group(function () {
			Route::get('', 'index')->name('index');
			Route::get('{user}', 'show')->name('show');
		});

	});

	require __DIR__ . '/auth.php';
});
