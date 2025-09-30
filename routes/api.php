<?php

use App\Http\Controllers\Api\{ActivityAdminApiController,
	ActivityApiController,
	Auth\ApiPasswordResetController,
	BoxApiController,
	ChurchApiController,
	ContactApiController,
	GoogleApiKeysApiController,
	HistoricalApiController,
	InsuranceCompanyApiController,
	LocationApiController,
	MessageApiController,
	NewsLetterApiController,
	OtherResourcesApiController,
	PaperApiController,
	ProgramApiController,
	SettingApiController,
	StatisticApiController,
	TrajetApiController,
	TrajetUserApiController,
	UserApiController,
	UserNotificationApiController,
	VehicleApiController};
use App\Http\Controllers\Api\FaqApiController;
use App\Http\Controllers\Api\TrajetStatusApiController;
use App\Http\Controllers\Api\TrajetPositionApiController;
use App\Http\Controllers\TrajetStatusController;
use App\Http\Controllers\Api\TripTrackingController;
use App\Http\Controllers\Api\RealTimeTrackingController;
use Illuminate\Support\Facades\Route;


// Routes pour l'authentification des canaux de diffusion en temps réel
Route::middleware(['auth:sanctum', 'api.key'])->group(function () {
    // Authentification pour les canaux privés de suivi en temps réel
    Route::post('/broadcasting/auth', [RealTimeTrackingController::class, 'authenticateChannel'])
        ->name('api.broadcasting.auth');
});

// Routes pour le suivi des positions des trajets
Route::middleware(['auth:sanctum', 'api.key'])->prefix('trajets/{trajet}')->group(function () {
    // Mettre à jour la position du conducteur (version 1 - à déprécier)
    Route::post('/position', [TripTrackingController::class, 'updateDriverPosition'])->name('api.trajets.position.update');
    
    // Obtenir la position actuelle du conducteur (version 1 - à déprécier)
    Route::get('/position', [TripTrackingController::class, 'getDriverPosition'])->name('api.trajets.position.get');
    
    // Obtenir l'historique des positions (version 1 - à déprécier)
    Route::get('/positions/history', [TripTrackingController::class, 'getPositionHistory'])->name('api.trajets.positions.history');
    
    // Routes pour la gestion des positions (version 2)
    Route::prefix('positions')->name('api.trajets.positions.')->group(function () {
        // Enregistrer une nouvelle position
        Route::post('', [TrajetPositionController::class, 'store'])->name('store');
        
        // Récupérer l'historique des positions
        Route::get('', [TrajetPositionController::class, 'index'])->name('index');
        
        // Récupérer la dernière position enregistrée
        Route::get('latest', [TrajetPositionController::class, 'latest'])->name('latest');
        
        // Supprimer toutes les positions (admin/conducteur uniquement)
        Route::delete('', [TrajetPositionController::class, 'destroyAll'])
            ->middleware('can:delete,trajet')
            ->name('destroy-all');
    });
});

// Routes pour la gestion des statuts de trajet
Route::middleware(['auth:sanctum', 'api.key'])->prefix('trajets/{trajet}')->group(function () {
    Route::prefix('status')->group(function () {
        // Démarrer un trajet
        Route::post('/demarrer', [TrajetStatusApiController::class, 'demarrer'])->name('api.trajets.status.demarrer');
        
        // Mettre en pause un trajet
        Route::post('/pause', [TrajetStatusApiController::class, 'pause'])->name('api.trajets.status.pause');
        
        // Reprendre un trajet après une pause
        Route::post('/reprendre', [TrajetStatusApiController::class, 'reprendre'])->name('api.trajets.status.reprendre');
        
        // Terminer un trajet
        Route::post('/terminer', [TrajetStatusApiController::class, 'terminer'])->name('api.trajets.status.terminer');
        
        // Obtenir l'état actuel d'un trajet
        Route::get('/etat', [TrajetStatusApiController::class, 'etat'])->name('api.trajets.status.etat');
        
        // Mettre à jour la position du conducteur
        Route::post('/position', [TripTrackingController::class, 'updateDriverPosition'])->name('api.trajets.position.update');
        
        // Obtenir la position actuelle du conducteur
        Route::get('/position', [TripTrackingController::class, 'getDriverPosition'])->name('api.trajets.position.get');
    });
    
    // Routes pour la gestion des positions GPS des trajets
    Route::prefix('positions')->group(function () {
        // Enregistrer une nouvelle position
        Route::post('/', [TrajetPositionApiController::class, 'store'])->name('api.trajets.positions.store');
        
        // Récupérer l'historique des positions
        Route::get('/', [TrajetPositionApiController::class, 'index'])->name('api.trajets.positions.index');
    });
});

// Autres routes API
Route::middleware('api.key')->group(function () {
	Route::controller(FaqApiController::class)->prefix("faqs")->group(function () {
		Route::get('', 'index');

		Route::get('top', 'top');
	});

	Route::get('settings', SettingApiController::class);
	Route::get('statistics', StatisticApiController::class);
	Route::post('contact', ContactApiController::class);
	Route::post('news-letter', NewsLetterApiController::class);

	Route::controller(OtherResourcesApiController::class)->group(function () {
		Route::get('mentions-legales', 'legalNotices');
		Route::get('politique-de-suppression-de-compte', 'psc');
		Route::get('conditions-generales-d-utilisation', 'cgu');
		Route::get('politique-de-confidentialite', 'privacyPolicy');
	});
});

Route::get('google-maps-keys', GoogleApiKeysApiController::class);

// Routes pour la gestion des états de trajet
Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('trajets/{trajet}/status')->group(function () {
        Route::post('/demarrer', [TrajetStatusController::class, 'demarrer']);
        Route::post('/pause', [TrajetStatusController::class, 'pause']);
        Route::post('/reprendre', [TrajetStatusController::class, 'reprendre']);
        Route::post('/terminer', [TrajetStatusController::class, 'terminer']);
        Route::get('/etat', [TrajetStatusController::class, 'etat']);
    });
});


Route::middleware('set-api-locale')->group(function () {
	Route::get('churches', ChurchApiController::class);
	Route::get('locations', LocationApiController::class);
	Route::get('insurance-companies', InsuranceCompanyApiController::class);

	Route::middleware('guest')->prefix('users')->group(function () {
		Route::controller(UserApiController::class)->group(function () {
			Route::post('register', 'register');
			Route::post('register-as-admin', 'registerAsAdmin');
			Route::post('login', 'login');
			Route::post('check-phone', 'checkPhoneNumber');
		});

		Route::post('reset-password', ApiPasswordResetController::class);
	});

	Route::middleware('auth:sanctum')->group(function () {


		Route::controller(UserApiController::class)->prefix("users")->group(function () {
			Route::get('refresh-user-data', 'refreshUserData');
			Route::get('check-account-status', 'checkAccountStatus');
			Route::post("update-papers", "updatePapers");
			Route::patch("update-account-informations", "updateAccountInformations");
			Route::post("update-profile-pic", "updateProfilePic");
		});

		Route::get("retrieve-user-papers", PaperApiController::class);

		Route::middleware('verified-user')->group(function () {

			Route::post('users/login-as-admin', [UserApiController::class, 'loginAsAdmin']);

			Route::controller(ActivityApiController::class)->prefix('activities')->group(function () {
				Route::get('', 'index');
//				Route::get('with-reservations', 'withReservations');
				Route::get('{slug}', 'get')->name('activities.trajets');
			});

			Route::middleware("has-admin-access")->prefix('admin')->group(function () {

				Route::controller(ProgramApiController::class)->prefix('programs')->group(function () {
					Route::get('', 'index');
					Route::post('', 'store');
					Route::get('{slug}', 'get');
					Route::post('{slug}/update', 'update');
					Route::delete('{slug}', 'destroy');
				});

				Route::controller(ActivityAdminApiController::class)->prefix('activities')->group(function () {
					Route::get('', 'index');
					Route::post('', 'store');
					Route::get('get-parentables', 'getParentables');
					Route::post('{slug}/update', 'update');
					Route::delete('{slug}', 'destroy');
					Route::post('{slug}/cancel', 'cancel');

					Route::get('load-impact-families', 'loadImpactFamilies');
					Route::get('load-departments', 'loadDepartments');
					Route::get('{slug}', 'get');
				});
			});

			Route::controller(VehicleApiController::class)->prefix('vehicles')->group(function () {
				Route::post('', 'store')->name("api.vehicles.store");
				Route::get('', 'index');
				Route::get('{slug}', 'get');
				Route::get('{slug}/trajets', 'getTrajets');
				Route::delete('{slug}', 'destroy');
				Route::post('{slug}', 'update');
				Route::post('{slug}/save-image', 'saveImage');
			});

			Route::controller(TrajetApiController::class)->prefix('trajets')->group(function () {
				Route::post('', 'store');
				Route::get('', 'index');
				Route::get('has-trip-in-progress', 'hasTripInProgress');
				Route::get('{slug}', 'get');
				Route::get('{slug}/passengers', 'passengers');
				Route::patch('{slug}/end', 'end');
				Route::patch('{slug}/initiator-rate', 'initiatorRate');
				Route::patch('{slug}/appliquant-rate', 'appliquantRate');
				Route::patch('{slug}/cancel', 'cancel');
				Route::patch('{slug}/update', 'update');
				Route::delete('{slug}', 'destroy');
				Route::get('{slug}/launch', 'destroy');
			});

			Route::controller(TrajetUserApiController::class)->prefix('reservations')->group(function () {
				Route::post('', 'store');
				Route::get('', 'index');
				Route::patch('{slug}', 'update');
				Route::patch('{slug}/cancel', 'cancel');
				Route::get('{slug}', 'get');
			});

			Route::controller(UserNotificationApiController::class)->prefix('notifications')->group(function () {
				Route::get('', 'index');
				Route::get('unread-count', 'unReadCount');
				Route::put('{slug}/read', 'markAsRead');
				Route::put('', 'markAllAsRead');
				Route::delete('', 'deleteAll');
			});

			Route::controller(UserApiController::class)->prefix('users')->group(function () {
				Route::post('logout', 'logout');
				Route::post('update-device-token', 'updateDeviceToken');
				Route::post('update-password', 'updatePassWord');
				Route::patch('update-locale', 'updateLocale');
				Route::get('can-update-profile', 'getCanUpdateProfile');
				Route::post('init-account-deleting', 'initAccountDeleting');
				Route::post('cancel-account-deleting', 'cancelAccountDeleting');
			});


			Route::controller(BoxApiController::class)->prefix('my-boxes')->group(function () {
				Route::get('', 'index');
				Route::get('{slug}', 'get');
				Route::patch('{slug}', 'markAsRead');
			});

			Route::post('messages', MessageApiController::class);
			Route::get('historical', HistoricalApiController::class);
		});
	});
});
