@php @endphp
<div class="tab-pane" id="profile-4" role="tabpanel" aria-labelledby="profile-tab-4">
	<div class="row">
{{--		<div class="col-12">--}}
			@forelse($user->vehicles as $vehicle)
				<vehicle-card class="col-sm-6" href="#">
					<div class="card product-card">
						<div class="card-img-top position-relative">
							<a href="{{ route('vehicles.show-verification', $vehicle) }}">
								<img src="{{ Storage::url($vehicle->getImage()?->image_path) }}"
										 alt="{{ $vehicle->brand . ' ' . $vehicle->immatriculation }}"
										 onerror="this.src='{{ asset("assets/images/empty-image.png") }}'"
										 class="img-prod img-fluid lazyload"
										 style="width: 100%; height: 280px; object-fit: cover"/>
							</a>
						</div>
						<div class="card-body">
							<a href="javascript:void(0);">
								<p class="prod-content mb-0 text-muted" style="height: 42px !important;">
									<b><i class="ph-duotone ph-info f-18"></i></b>:
									{{ $vehicle->brand . ' ' . $vehicle->immatriculation }}
								</p>
							</a>
							<div class="d-flex align-items-center justify-content-between mt-2">
								<h6 class="mb-0 text-truncate">
									<i class="ti ti-calendar"></i>: <b>
										{{ formatDateBasedOnLocale($vehicle->created_at) }}
									</b>
								</h6>
								<div class="btn-prod-cart card-body position-absolute end-0 bottom-0"
										 style="display: flex; justify-content: space-around; align-items: center; flex-direction: row !important; flex-wrap: wrap;">
									<a href="{{ route('vehicles.show-verification', $vehicle) }}">
										<div class="btn btn-primary">
											<i class="fas fa-eye text-white"></i>
										</div>
									</a>
								</div>
							</div>
						</div>
					</div>
				</vehicle-card>
			@empty
				<x-empty-list/>
			@endforelse
{{--		</div>--}}
	</div>
</div>
