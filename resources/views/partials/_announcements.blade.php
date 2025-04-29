@php use Carbon\Carbon;use Illuminate\Support\Facades\Storage; @endphp
@php @endphp
@php @endphp

<div class="offcanvas pc-announcement-offcanvas offcanvas-end" tabindex="-1" id="notifications"
		 aria-labelledby="announcementLabel">
	<div class="offcanvas-header">
		<h5 class="offcanvas-title" id="announcementLabel">@lang("Notifications")</h5>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
	</div>
	<div class="offcanvas-body">
		<div class="position-relative mb-4">
			<input class="form-control pe-5" type="search" id="notification-search" placeholder="@lang('Rechercher dans les notifications')">
			<span id="clear-search" style="position: absolute; top: 50%; right: 1rem; transform: translateY(-50%); cursor: pointer; display: none;">
        &times;
    </span>
		</div>
	@forelse($userFormatedNotifications as $dateAsKey => $items)
			<div class="group-notification mb-4">
				<p class="text-span mt-4 notification-date">
					@php
						$date = Carbon::createFromFormat("Y-m-d", str($dateAsKey)->take(10));
						if($date->diffInDays() > 1){
								echo formatDateBasedOnLocale($date);
						} elseif ($date->diffInDays() === 1){
								echo __("Hier");
						} else {
								echo __("Aujourd'hui");
						}
					@endphp
				</p>

				@foreach($items as $item)
					<div class="card mb-3 notification-card">
						<div class="card-body">
							<div class="align-items-center d-flex flex-wrap gap-2 mb-3">
								<div class="badge bg-light-success f-12">
									<p class="mb-0 text-muted">{{ formatTimeBasedOnLocale($item->updated_at) }}</p>
								</div>
							</div>
							<h5 class="mb-3 notification-title">{{ $item->title }}</h5>
							<p class="text-muted notification-content">{{ $item->content }}</p>
							<img src="{{ $item->imagePath ? Storage::url($item->imagePath) : asset('assets/images/empty-image.png') }}"
									 alt="img" class="img-fluid mb-3 rounded-3 img-post"
									 onclick="document.location.href = '{{ $item->url }}'"
									 onerror="this.src = '{{ asset('assets/images/empty-image.png') }}'"/>
							<div class="row">
								<div class="col-12">
									<div class="d-grid">
										<a href="{{ $item->url }}" class="btn btn-outline-primary col-12">@lang('Voir')</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				@endforeach
			</div>
		@empty
			<x-empty-list :message="__('Aucune nouvelle notification à afficher')"/>
		@endforelse

	</div>
</div>
