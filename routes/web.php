<?php

use App\Enums\DemandeStatutEnum;
use App\Http\Controllers\{ActivityController,
	AdminController,
	CalendarController,
	ChurchController,
	DashboardController,
	DepartmentController,
	ImpactFamilyController,
	MobileAppUserController,
	NotificationController,
	ProfileController,
	ProgramController,
	SetLocaleController,
	TitleController,
	TrajetController,
	UserController,
	VehicleController};
use App\Models\User;
use Illuminate\Support\Facades\Route;


Route::get('test', function () {

	$query = fn($builder) => $builder
		->whereDate('trajet_user.created_at', today()->subDay())
		->whereNot('initiator_rate', 0)
		->whereNot('appliquant_rate', 0)
		->where('status', DemandeStatutEnum::ACCEPTED);

	$result = User::query()->select('id')
		->withSum(['reservations as appliquant_received_rates_sum' => $query], 'appliquant_rate')
		->withSum(['receivedPropositions as initiator_received_rates_sum' => $query], 'initiator_rate')
		->withCount(['reservations' => $query])
		->withCount(['receivedPropositions' => $query])
		->get()
		->each(function (User $user) {

			$user->update([
				'initiator_rates_sum' => $user->getAttribute('initiator_received_rates_sum') ?? 0,
				'initiator_rates_count' => $user->getAttribute('received_propositions_count'),
				'appliquant_rates_sum' => $user->getAttribute('appliquant_received_rates_sum') ?? 0,
				'appliquant_rates_count' => $user->getAttribute('reservations_count')
			]);
			return $user->refresh();
		});

	return $result;
	/**
	 * @var User $user
	 */
	/*$user = User::query()->firstWhere('phone', '+228 99245958');

//	$user->notify(new FcmNotification("Hi", "Comment vas-tu", "Ceci est un test"));
	(new FcmDirectNotification('Hi', 'Comment vas-tu?', $user->getDeviceTokens()))->send();*/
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

		Route::controller(ProfileController::class)->prefix('mon-compte')->name('stars.profile.')->group(function () {
			Route::get('', 'show')->name('show');
		});

		Route::resource('programmes', ProgramController::class)
			->parameter('programmes', 'program')
			->names('programs');

		Route::middleware(['admin'])->group(function () {
			Route::resource('eglises', ChurchController::class)
				->parameter('eglises', 'church')
				->names('churches');
		});


		Route::controller(ActivityController::class)->prefix('activities')->name('activities.')->group(function () {
			Route::get('parentables', 'getParentables')->name('get-parentables');
			Route::post('search', 'search')->name('search');
		});

		Route::resource('activites', ActivityController::class)
			->parameter('activites', 'activity')
			->names('activities');

		Route::resource('departements', DepartmentController::class)
			->parameter('departements', 'department')
			->names('departments');

		Route::get('titles/{title}/holders', [TitleController::class, 'holders'])->name('titles.holders');

		Route::resource('titles', TitleController::class)->except(['edit', 'create']);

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
			Route::get('{vehicle}/valider', 'showValidation')->name('show-verification');
			Route::patch('{vehicle}/valider', 'storeValidation')->name('store-verification');
			Route::get('{vehicle}/details', 'show')->name('show');
			Route::get('mes-validation', 'myValidations')->name('my-verifications');
			Route::get('en-attente-de-correction', 'temporallyRejected')->name('temporally-rejected');
			Route::get('categoriquement-rejette', 'categoricallyRejected')->name('categorically-rejected');
			Route::get('vehicles-unverified', 'unverifiedfiter')->name('vehicles.unverified');
			Route::post('search', 'search')->name('search');
		});

		Route::controller(TrajetController::class)->prefix('trajets')->name('trips.')->group(function () {
			Route::get('', 'index')->name('index');
			Route::get('{trajet}', 'show')->name('show');
			Route::post('', 'search')->name('search');
//			Route::get('/paginated', 'paginate')->name('paginate');
		});

		Route::controller(MobileAppUserController::class)->prefix('utilisateurs-mobile')->name('app-users.')->group(function () {
			Route::get('', 'index')->name('index');
			Route::get('{user}', 'show')->name('show');
			Route::post('', 'search')->name('search');
		});

		Route::resource('familles-d-impact', ImpactFamilyController::class)
			->parameter('familles-d-impact', 'impactFamily')
			->names('impact-families');

		Route::controller(NotificationController::class)->prefix('notifications')
			->name('notifications.')->group(function () {
				Route::get('tout-supprimer', 'deleteAll')->name('delete-all');
				Route::get('tout-lire', 'markAllAsRead')->name('read-all');
				Route::get('{notification}/lire', 'markAsRead')->name('read');
			});

		Route::controller(CalendarController::class)->prefix('calendar')->name('calendar.')->group(function () {
			Route::get('', 'show')->name('show');
			Route::get('load', 'load')->name('load');
		});
	});

	require __DIR__ . '/auth.php';
});
