<?php

use App\Enums\LocaleEnum;
use App\Http\Controllers\{
	ActivityController,
	AdminController,
	CalendarController,
	CGUController,
	ChurchController,
	ContactMessageController,
	DashboardController,
	DepartmentController,
	FaqController,
	ImpactFamilyController,
	InsuranceCompanyController,
	LegalNoticesController,
	LogController,
	MobileAppUserController,
	NotificationController,
	PrivacyPolicyController,
	ProfileController,
	ProgramController,
	PSCController,
	SetLocaleController,
	SettingController,
	TitleController,
	TrajetController,
	UserController,
	VehicleController
};
use App\Models\User;
use App\Notifications\FcmDirectNotification;
use App\Notifications\FcmNotification;
use App\Tasks\ComputeUserRateTask;
use Illuminate\Support\Facades\Route;


//Route::get('test', function () {
//});

// Route::view("test", "test");

Route::get("test", function () {

	User::query()->with("deviceTokens")->get()->each(function (User $user) {

		if ($user->locale === LocaleEnum::FR) {
			$title = "Mise à jour importante de sécurité";
			$message = "Déconnexion automatique. Mise à jour requise : vous serez bientôt déconnecté pour des raisons de sécurité. Veuillez mettre à jour l’app ICC TOGO pour vous reconnecter sans problème.";
			$content = "Mise à jour requise : vous serez bientôt déconnecté pour des raisons de sécurité. Veuillez mettre à jour l'application ICC TOGO pour vous reconnecter sans problème.";
		} else {
			$title = "Important security update";
			$message = "Automatic disconnection. Required update: You will be automatically disconnected for security reasons. Please update the ICC TOGO app to reconnect without any problem.";
			$content = "Required update: You will be automatically disconnected for security reasons. Please update the ICC TOGO app to reconnect without any problem.";
		}

		$user->notify(new FcmNotification($title, $message, $content));

		// $user->deviceTokens()->delete();
	});



	return "OK";
});


Route::get('', fn() => to_route('login'));

Route::post('set-locale', SetLocaleController::class)->name('set-locale');

Route::middleware('set-locale')->group(function () {

	Route::view('politique-de-suppression-de-compte', 'others.account-deleting-policies');

	Route::middleware(['auth', 'admin-has-church'])->group(function () {

		Route::controller(DashboardController::class)->prefix('dashboard')->name('dashboard')->group(function () {
			Route::get('', 'index');
			Route::name(".")->group(function () {
				Route::get('trajets/{type?}', 'trajets')->name('trajets');
			});
		});

		Route::controller(ProfileController::class)->prefix("profile")->name("profile.")->group(function () {
			Route::middleware('auth')->group(function () {
				Route::get('profile', 'edit')->name('edit');
				Route::patch('profile', 'update')->name('update');
				Route::delete('profile', 'destroy')->name('destroy');
			});
		});


		Route::controller(ContactMessageController::class)->prefix("messages")->name("messages.")->group(function () {
			Route::get('contacts', 'index')->name('index');
			Route::get('{contact_message}', 'show')->name('show');
			Route::patch('{contact_message}/mark-as-read', 'markAsProcessed')->name('mark-as-process');
			Route::patch('{contact_message}/process', 'process')->name('process');
		});

		Route::controller(FaqController::class)->prefix("faqs")->name("faqs.")->group(function () {
			Route::get('edite/{faq?}', 'edit')->name('edit');
			Route::post('enregistrer/{faq?}', 'store')->name('store');
			Route::post('update-order', 'updateOrder')->name('update-order');
			Route::post("{faq}/update-status", 'updateStatus')->name("update-status");
		});

		Route::resource('faqs', FaqController::class)->only(['index', 'destroy', 'show']);

		Route::controller(InsuranceCompanyController::class)->prefix("compagnies-d-assurance")->name("insurance-companies.")->group(function () {
			Route::get('', 'index')->name("index");
			Route::get('{insuranceCompany}/details', 'show')->name("show");
		});

		Route::controller(ProfileController::class)->prefix('compte-de-star')->name('stars.profile.')->group(function () {
			Route::get('{star?}', 'show')->name('show');
		});

		Route::resource('programmes', ProgramController::class)
			->parameter('programmes', 'program')
			->names('programs');

		Route::middleware(['admin'])->group(function () {

			Route::controller(ChurchController::class)->prefix("eglises")->name("churches.")->group(function () {
				Route::get("change/{church}", "change")->name("change");
				Route::get("select", "select")->name("select");
			});

			Route::resource('eglises', ChurchController::class)
				->parameter('eglises', 'church')
				->names('churches');
		});


		Route::controller(ActivityController::class)->prefix('activities')->name('activities.')->group(function () {
			Route::get('parentables', 'getParentables')->name('get-parentables');
			Route::get('search', 'search')->name('search');
			Route::get('reprogrammation', 'reprogrammation')->name('reprogrammation');
			Route::get('non-valide', 'unValidated')->name('un-validated');
			Route::get('{activity}/valider', 'performValidation')->name('validate');
			Route::post('reprogrammation', 'storeReprogrammation')->name('store-reprogrammation');
			Route::patch('{activity}/cancel', 'cancel')->name('cancel');
		});

		Route::resource('activites', ActivityController::class)
			->parameter('activites', 'activity')
			->names('activities');

		Route::resource('departements', DepartmentController::class)
			->parameter('departements', 'department')
			->names('departments');

		Route::get('titles/{title}/holders', [TitleController::class, 'holders'])->name('titles.holders');

		Route::resource('titles', TitleController::class)->except(['edit', 'create']);

		Route::get("stars/{star}/parcours", [AdminController::class, 'timeline'])->name("stars.timeline");
		Route::resource('stars', AdminController::class);

		Route::resource('faqs', FaqController::class)->only(['index', 'destroy', 'show']);

		Route::controller(UserController::class)->prefix('utilisateurs')->name('users.')->group(function () {
			Route::get('nouvelles-demandes', 'unverified')->name('unverified');
			Route::get('', 'verified')->name('verified');
			Route::get('{user}/valider', 'showValidation')->name('show-verification');
			Route::patch('{user}/valider', 'storeValidation')->name('store-verification');
			Route::get('{user}/details', 'show')->name('show');
			Route::get('mes-validations', 'myValidations')->name('my-verifications');
			Route::get('en-attente-de-correction', 'temporallyRejected')->name('temporally-rejected');
			Route::get('categoriquement-rejette', 'categoricallyRejected')->name('categorically-rejected');
		});

		Route::controller(VehicleController::class)->prefix('vehicles')->name('vehicles.')->group(function () {
			Route::get('nouvelles-demandes', 'unverified')->name('unverified');
			Route::get('', 'verified')->name('verified');
			Route::get('{vehicle}/valider', 'showValidation')->name('show-verification');
			Route::patch('{vehicle}/valider', 'storeAllPapersValidation')->name('store-all-papers-validation');
			Route::patch('{vehicle}/{paper}/valider', 'storeOnePaperValidation')->name('store-one-paper-validation');
			Route::get('{vehicle}/details', 'show')->name('show');
			Route::get('mes-validation', 'myValidations')->name('my-verifications');
			Route::get('en-attente-de-correction', 'temporallyRejected')->name('temporally-rejected');
			Route::get('categoriquement-rejette', 'categoricallyRejected')->name('categorically-rejected');
			Route::get('vehicles-unverified', 'unverifiedfiter')->name('vehicles.unverified');
			Route::post('search', 'search')->name('search');
			Route::get('assurance-expire', 'expiredInsurance')->name('expired-insurance');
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
			//			Route::get('s', 'search')->name('search');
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

		Route::controller(LogController::class)->prefix('logs')->name('logs.')->group(function () {
			Route::get('', 'index')->name('index');
			Route::post('filtrer', 'filter')->name('filter');
		});

		Route::controller(CGUController::class)->prefix("conditions-generales-d-utilisation")->name("cgu.")->group(function () {
			Route::get('', 'show')->name('show');
			Route::get('modifier', 'edit')->name('edit');
			Route::post('enregistrer', 'update')->name('update');
		});

		Route::controller(PSCController::class)->prefix("politique-de-suppression-de-compte")->name("psc.")->group(function () {
			Route::get('', 'show')->name('show');
			Route::get('modifier', 'edit')->name('edit');
			Route::post('enregistrer', 'update')->name('update');
		});

		Route::controller(LegalNoticesController::class)->prefix("mentions-legales")->name("legal_notices.")->group(function () {
			Route::get('', 'show')->name('show');
			Route::get('modifier', 'edit')->name('edit');
			Route::post('enregistrer', 'update')->name('update');
		});

		Route::controller(PrivacyPolicyController::class)->prefix("politique-de-confidentialite")->name("privacy_policy.")->group(function () {
			Route::get('', 'show')->name('show');
			Route::get('modifier', 'edit')->name('edit');
			Route::post('enregistrer', 'update')->name('update');
		});

		Route::controller(SettingController::class)->prefix("parametres")->name("settings.")->group(function () {
			Route::get('', 'index')->name('index');
			Route::post('{setting}/modifier', 'update')->name('update');
		});
	});

	require __DIR__ . '/auth.php';
});
