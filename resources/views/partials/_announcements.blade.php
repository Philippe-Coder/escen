@php @endphp
@php @endphp

<div class="offcanvas pc-announcement-offcanvas offcanvas-end" tabindex="-1" id="notifications"
		 aria-labelledby="announcementLabel">
	<div class="offcanvas-header">
		<h5 class="offcanvas-title" id="announcementLabel">@lang("Notifications")</h5>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
	</div>
	<div class="offcanvas-body">
		@forelse($userFormatedNotifications as $date => $item)
			<div class="card mb-2">
				<div class="card-body">
					<div class="d-flex">
						<div class="flex-shrink-0">
							<i class="fas {{ $item->icon }} text-primary text-lg"></i>
						</div>
						<div class="flex-grow-1 ms-3">
							<span class="float-end text-sm text-muted">
								@php
									if(($date = $item->created_at)->diffInDays() > 1){
										echo formatDatetimeBasedOnLocale($date, join: true);
									} elseif ($date->diffInDays() === 1){
										echo __("Hier");
									} else {
										echo __("Aujourd'hui");
									}
								@endphp
							</span>
							<h5 class="text-body mb-2">{{$item->title}}</h5>
							<p class="mb-2"><span class="text-dark">{{ $item->content }}</span></p>
							<a href="{{ $item->url }}" class="btn btn-primary col-12">@lang('Voir')</a>
						</div>
					</div>
				</div>
			</div>
		@empty
			<x-empty-list :message='__("Aucune nouvelle notification à afficher")'/>
		@endforelse
	</div>
</div>
