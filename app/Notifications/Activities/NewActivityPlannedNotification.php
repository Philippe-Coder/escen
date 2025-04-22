<?php

namespace App\Notifications\Activities;

use App\Jobs\NotifyConcernedPeopleJob;
use App\Models\{Activity, User};
use App\Notifications\FcmNotification;

class NewActivityPlannedNotification extends FcmNotification
{
	private string $contentText = "";

	public function setContentText(): void
	{
		$this->contentText = $this->getContent();
	}

	public function __construct(
		public User     $user,
		private readonly Activity $activity,
	)
	{
		$this->locale = $this->user->locale->camelLowerName();

		parent::__construct(
			__("Programmation d'activité", locale: $this->locale),
			__("Une nouvelle activité vient d'être programmée", locale: $this->locale),
			$this->contentText
		);
	}

	private function getContent(): string
	{
		app()->setLocale($this->locale);

		return transformStringBasedOnTokens(
			getApiSentence('new-activity-scheduled', $this->user->locale),
			[
				'fullName' => $this->user->getFullName(),
				'source' => $this->getSource(),
				'activity' => $this->activity->getAttribute('name'),
				'date' => formatDatetimeBasedOnLocale($this->activity->getAttribute('date'), join: true),
			]
		);
	}

	private function getSource(): string
	{
		$source = $this->user->getAttribute('source');
		return match ($source) {
			NotifyConcernedPeopleJob::DEPARTMENT => __("département", locale: $this->locale),
			NotifyConcernedPeopleJob::CHURCH => __("église", locale: $this->locale),
			NotifyConcernedPeopleJob::IMPACT_FAMILY => __("famille d'impact", locale: $this->locale),
		};
	}

}
