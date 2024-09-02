@php use Illuminate\Support\Carbon; @endphp
<div class="offcanvas pc-announcement-offcanvas offcanvas-end" tabindex="-1" id="notifications"
		 aria-labelledby="announcementLabel">
	<div class="offcanvas-header">
		<h5 class="offcanvas-title" id="announcementLabel">What's new announcement?</h5>
		<button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
	</div>
	<div class="offcanvas-body">
		@forelse(getUserFormatedNotifications() as $date => $notifications)
			<p class="text-span">
				@php
					if(($date = Carbon::createFromFormat('Y-m-d', $date))->diffInDays() > 1){
						echo formatDateBasedOnLocale(Carbon::createFromFormat('Y-m-d', $date));
					} elseif ($date->diffInDays() === 1){
						echo __("Hier");
					} else {
						echo __("Aujourd'hui");
					}
				@endphp
			</p>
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
						<h5 class="mb-3">{{ $notification->data['title'] }}</h5>
						<p class="text-muted">
							{{ $notification->data['content'] }}
						</p>
						@isset($notification->data['url'])
							<div class="row">
								<div class="col-12">
									<div class="d-grid">
										<a class="btn btn-outline-primary" href="{{ $notification->data['url'] }}">
											{{__("Valider l'identité ")}}
										</a>
									</div>
								</div>
							</div>
						@endisset
					</div>
				</div>
			@endforeach
		@empty
			<x-empty-list/>
		@endforelse
		<div class="card mb-3">
			<div class="card-body">
				<div class="align-items-center d-flex flex-wrap gap-2 mb-3">
					<div class="badge bg-light-warning f-12">Offer</div>
					<p class="mb-0 text-muted">2 hour ago</p>
					<span class="badge dot bg-warning"></span>
				</div>
				<h5 class="mb-3">Able Pro is in best offer price</h5>
				<p class="text-muted">Download Able Pro exclusive on themeforest with best price. </p>
				<a
					href="https://1.envato.market/c/1289604/275988/4415?subId1=phoenixcoded&u=https%3A%2F%2Fthemeforest.net%2Fitem%2Fable-pro-responsive-bootstrap-4-admin-template%2F19300403"
					target="_blank"
				><img src="../assets/images/layout/img-announcement-2.png" alt="img" class="img-fluid"
					/></a>
			</div>
		</div>

		<p class="text-span mt-4">Yesterday</p>
		<div class="card mb-3">
			<div class="card-body">
				<div class="align-items-center d-flex flex-wrap gap-2 mb-3">
					<div class="badge bg-light-primary f-12">Blog</div>
					<p class="mb-0 text-muted">12 hour ago</p>
					<span class="badge dot bg-warning"></span>
				</div>
				<h5 class="mb-3">Featured Dashboard Template</h5>
				<p class="text-muted">Do you know Able Pro is one of the featured dashboard template selected by Themeforest
					team.?</p>
				<img src="../assets/images/layout/img-announcement-3.png" alt="img" class="img-fluid"/>
			</div>
		</div>
		<div class="card mb-3">
			<div class="card-body">
				<div class="align-items-center d-flex flex-wrap gap-2 mb-3">
					<div class="badge bg-light-primary f-12">Announcement</div>
					<p class="mb-0 text-muted">12 hour ago</p>
					<span class="badge dot bg-warning"></span>
				</div>
				<h5 class="mb-3">Buy Once - Get Free Updated lifetime</h5>
				<p class="text-muted">Get the lifetime free updates once you purchase the Able Pro.</p>
				<img src="../assets/images/layout/img-announcement-4.png" alt="img" class="img-fluid"/>
			</div>
		</div>
	</div>
</div>
