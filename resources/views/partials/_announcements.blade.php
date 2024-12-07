@php use Illuminate\Support\Carbon; @endphp

<div class="offcanvas pc-announcement-offcanvas offcanvas-end" tabindex="-1" id="notifications"
		 aria-labelledby="announcementLabel">
	<div class="offcanvas-header">
		<h5 class="offcanvas-title" id="announcementLabel">@lang("Notifications")</h5>
		<button type="button" class="btn btn-primary" data-bs-placement="top"
						onclick="document.location.href = '{{ route('notifications.read-all') }}';" title="{{__("Supprimer toutes les notifications")}}"
		><i class="ph-duotone ph-trash"></i>
		</button>
		<button type="button" class="btn btn-primary" data-bs-toggle="tooltip" data-bs-placement="top"
			onclick="document.location.href = '{{route('notifications.read-all')}}'"
			title="{{__("Marquer toutes les notifications comme lues")}}"
		><i class="ph-duotone ph-list-checks"></i>
		</button>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
	</div>
	<div class="offcanvas-body">
		@forelse($userFormatedNotifications as $date => $notifications)
		{{--	<p class="text-span">
				@php
					if(($date = Carbon::createFromFormat('Y-m-d', $date))->diffInDays() > 1){
						echo formatDateBasedOnLocale($date);
					} elseif ($date->diffInDays() === 1){
						echo __("Hier");
					} else {
						echo __("Aujourd'hui");
					}
				@endphp
			</p>--}}
		@php($notificationTitle = "Validation de véhicule")
			@foreach($notifications as $notification)
				<div class="card mb-3">
					<div class="card-body">
						<div class="align-items-center d-flex flex-wrap gap-2 mb-3">
							<p class="mb-0 text-muted">
								@php
									$createdAt = $notification->created_at;
									if($createdAt->diffInHours() >= 1) {
										echo $createdAt->translatedFormat(( app()->getLocale() === 'en' ? 'h' : 'H') . ':i a');
									} elseif (($minutes = $createdAt->diffInMinutes()) > 1 ){
										echo __("Il y a ") . $minutes . ' minutes';
									} else {
										echo __("À l'instant");
									}
								@endphp
							</p>
						</div>
						<h5 class="mb-3">{{ $notification->data['title'] ?? "Titre"}}</h5>
						<p class="text-muted">
							{{ $notification->data['content'] ?? "lorem20" }}
						</p>
							<div class="row">
								<div class="col-12">
									<div class="d-grid">
										<a class="btn btn-outline-primary" href="{{ route('vehicles.show', $notification) }}">
											{{__("Procéder à la vérification")}}
										</a>
									</div>
								</div>
							</div>
					</div>
				</div>
			@endforeach
		@empty
			<x-empty-list :message='__("Aucune nouvelle notification à afficher")'/>
		@endforelse
	</div>
</div>
