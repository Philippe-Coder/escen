<?php

namespace App\Notifications;

use App\Enums\LocaleEnum;

class NewConnectionDetectedNotification extends FcmNotification
{

	public function __construct(LocaleEnum $userLocale, private readonly ?string $brand, private readonly ?string $model)
	{
		$this->locale = $userLocale->name;

		parent::__construct(
			__("Nouvelle connexion détectée", locale: $this->locale),
			__("Un appareil vient d'accéder à votre compte", locale: $this->locale),
			$this->getContent($userLocale)
		);
	}

	public function getContent(LocaleEnum $userLocale): string
	{
		return transformStringBasedOnTokens(
			getApiSentence("new-connection-detected", $userLocale), [
			"model" => $this->model,
			"brand" => $this->brand
		]);
	}
}
