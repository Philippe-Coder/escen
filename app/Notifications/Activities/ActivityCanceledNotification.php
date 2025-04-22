<?php

namespace App\Notifications\Activities;

use App\Jobs\NotifyConcernedPeopleJob;
use App\Models\{Activity, User};
use App\Notifications\FcmNotification;

class ActivityCanceledNotification extends FcmNotification
{
	private string $contentText = '';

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
			__("Annulation d'activité", locale: $this->locale),
			__("Annulation de l'activité", ['data' => $this->activity->name], $this->locale),
			$this->contentText
		);
	}

	private function getContent(): string
	{
		app()->setLocale($this->locale);

		return transformStringBasedOnTokens(
			getApiSentence('activity-canceled', $this->user->locale),
			[
				'source' => $this->getSource(),
				'name' => $this->getSourceName(),
				'activity' => $this->activity->getAttribute('name'),
				'program' => $this->activity->program->name,
				'date' => formatDatetimeBasedOnLocale($this->activity->getAttribute('date'), join: true),
			]
		);
	}

	private function getSource(): string
	{
		return match ($this->user->getAttribute('source')) {
			NotifyConcernedPeopleJob::DEPARTMENT => __("du département", locale: $this->locale),
			NotifyConcernedPeopleJob::CHURCH => __("de l'église", locale: $this->locale),
			NotifyConcernedPeopleJob::IMPACT_FAMILY => __("de la famille d'impact", locale: $this->locale),
		};
	}

	private function getSourceName(): string
	{
		return match ($this->user->getAttribute('source')) {
			NotifyConcernedPeopleJob::DEPARTMENT => $this->user->department?->name ?? "",
			NotifyConcernedPeopleJob::CHURCH => $this->user->church?->name ?? "",
			NotifyConcernedPeopleJob::IMPACT_FAMILY => $this->user->impactFamily?->name ?? "",
		};
	}
}
