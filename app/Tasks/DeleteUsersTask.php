<?php

namespace App\Tasks;

use App\Models\{Paper, User, Vehicle};
use App\Notifications\Accounts\AccountDeletingInitNotification;

class DeleteUsersTask
{
	public function __invoke(): void
	{
		User::query()->whereDate('account_deleting_init_date', today()->subDays(30))->get()->each(fn(User $user) => $this->deleteUserData($user));
	}

	private function deleteUserData(User $user): void
	{
		delete_file($user->profilePictureInstance->image_path); // Suppression de l'image de profil

		$user->setDefaultProfilePicture(); // Assignation d'une image de profil par défaut. Ça permettra d'éviter des erreurs

		$user->vehicles->each(function (Vehicle $vehicle) {
			$vehicle->image()->delete(); //Suppression de l'image du véhicule

			// Suppression des papiers du véhicule
			$vehicle->papers->each(function (Paper $paper) {
				$paper->images()->delete();
				$paper->delete();
			});

			$vehicle->delete();
		});

		$user->notifications()->delete();
		$user->delete();

		$user->notify(new AccountDeletingInitNotification($user->locale->camelLowerName()));
	}
}
