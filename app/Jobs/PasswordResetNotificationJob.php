<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\FcmDirectNotification;
use Google\Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\{InteractsWithQueue, SerializesModels};

class PasswordResetNotificationJob implements ShouldQueue
{
	use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

	public function __construct(public readonly User $user)
	{
	}

	/**
	 * @throws Exception
	 */
	public function handle(): void
	{
		(new FcmDirectNotification(
			__("Mot de passe réinitialisé"),
			__("Votre mot de passe vient d'être réinitialisé. Merci de bien vouloir vous reconnecter"),
			$this->user->getDeviceTokens()
		))->send();
	}
}
