@php use Illuminate\Support\Facades\Storage; @endphp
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
			{{--<div class="card mb-2">
				<div class="card-body">
					<div class="d-flex">
						<div class="flex-shrink-0">
							<i class="fas {{ $item->icon }} text-primary text-lg"></i>
						</div>
						<div class="flex-grow-1 ms-3">
							<span class="float-end text-sm text-muted">
								@php
									if(($date = $item->updated_at)->diffInDays() > 1){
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
			</div>--}}

			<div class="card mb-3">
				<div class="card-body">
					<div class="align-items-center d-flex flex-wrap gap-2 mb-3">
						<div class="badge bg-light-success f-12">
							<p class="mb-0 text-muted">@php
									if(($date = $item->updated_at)->diffInDays() > 1){
										echo formatDatetimeBasedOnLocale($date, join: true);
									} elseif ($date->diffInDays() === 1){
										echo __("Hier");
									} else {
										echo __("Aujourd'hui");
									}
								@endphp</p>
							{{--						<span class="badge dot bg-warning"></span>--}}
						</div>
					</div>
					<h5 class="mb-3">{{$item->title}}</h5>
					<p class="text-muted">{{ $item->content }}</p>
					<img src="{{
						$item->imagePath ?
						Storage::url($item->imagePath) :
						asset("assets/images/empty-image.png")
					}}" alt="img" class="img-fluid mb-3 rounded-3" onerror="this.src = '{{asset("assets/images/empty-image.png")}}'"/>
					<div class="row">
						<div class="col-12">
							<div class="d-grid">
								<a href="{{ $item->url }}" class="btn btn-primary col-12">@lang('Voir')</a>
							</div>
						</div>
					</div>
				</div>
			</div>

		@empty
			<x-empty-list :message='__("Aucune nouvelle notification à afficher")'/>
		@endforelse
	</div>
</div>
