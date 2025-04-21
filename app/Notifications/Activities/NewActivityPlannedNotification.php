<?php

namespace App\Notifications\Activities;

use App\Jobs\NotifyConcernedPeopleJob;
use App\Models\{Activity, User};
use App\Notifications\FcmNotification;

class NewActivityPlannedNotification extends FcmNotification
{
	public function __construct(
		private readonly User     $user,
		private readonly Activity $activity,
	)
	{
		$this->locale = $this->user->locale->camelLowerName();

		parent::__construct(
			__("Programmation d'activité", locale: $this->locale),
			__("Une nouvelle activité vient d'être programmée", locale: $this->locale),
			$this->getContent()
		);
	}

	private function getContent(): string
	{
		app()->setLocale($this->locale);
		return getApiSentence('new-activity-scheduled', $this->user->locale)
			->replace(':fullName', $this->user->getFullName())
			->replace(':source', $this->getSource())
			->replace(':activity', $this->activity->getAttribute('name'))
			->replace(':date', formatDatetimeBasedOnLocale($this->activity->getAttribute('date'), join: true));
	}

	private function getSource(): string
	{
		$source = $this->user->getAttribute('source');
		return match ($source) {
			NotifyConcernedPeopleJob::DEPARTMENT => __("département", locale:  $this->locale),
			NotifyConcernedPeopleJob::CHURCH => __("église", locale:  $this->locale),
			NotifyConcernedPeopleJob::IMPACT_FAMILY => __("famille d'impact", locale:  $this->locale),
		};
	}
}
