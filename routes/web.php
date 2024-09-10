<?php

use App\Http\Controllers\{ActivityController,
	AdminController,
	ChurchController,
	DashboardController,
	DepartmentController,
	ImpactFamilyController,
	MobileAppUserController,
	NotificationController,
	ProfileController,
	ProgramController,
	SetLocaleController,
	TrajetController,
	UserController,
	VehicleController};
use App\Models\{Trajet, User};
use App\Notifications\FcmNotification;
use Illuminate\Support\Facades\Route;


Route::get('test', function () {
//	return (fake('fr_FR')->randomHtml);
	$content = "<p>
		The validation of your automobile parts has been suspended for the following reasons:
		<p><strong>
		<ul>
		<li>Motif1 </li>
		<li>Motif2</li>
</ul>
</strong></p>
			We invite you to contact us for any assistance or additional information.
		</p>";
	User::query()->firstWhere('email', 'kokou@gmail.com')->notify(new FcmNotification(
		fake('fr_FR')->sentence(),
//		"<p>Bonjour; nouvelle demande de vérification de compte de la part de :fullName. Cliquez sur le bouton ci-dessous pour procéder au traitement.
//		</p>",
		fake()->sentence,
		$content,
	));
	return $content;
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

		Route::get('activities/get-scopes/{scope}', [ActivityController::class, 'getScopes'])->name('activities.get-scopes');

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
			Route::get('{vehicle}/valider', 'showValidation')->name('show-verification');
			Route::patch('{vehicle}/valider', 'storeValidation')->name('store-verification');
			Route::get('{vehicle}/details', 'show')->name('show');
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

		Route::resource('familles-d-impact', ImpactFamilyController::class)
			->parameter('familles-d-impact', 'impactFamily')
			->names('impact-families');

		Route::controller(NotificationController::class)->prefix('notifications')
			->name('notifications.')->group(function () {
				Route::get('tout-supprimer', 'deleteAll')->name('delete-all');
				Route::get('tout-lire', 'markAllAsRead')->name('read-all');
				Route::get('{notification}/lire', 'markAsRead')->name('read');
			});
	});

	require __DIR__ . '/auth.php';
});
