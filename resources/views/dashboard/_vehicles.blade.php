@php use App\Enums\TypeVehicleEnum;use Illuminate\Support\Facades\Storage; @endphp

<div class="card col-12">
	<div class="card-body border-bottom pb-0">
		<div class="d-flex align-items-center justify-content-between">
			<h5 class="mb-0">{{__("Véhicules en attente de validation")}}</h5>
		</div>
		<ul class="nav nav-tabs analytics-tab" id="myTab" role="tablist">
			<li class="nav-item" role="presentation">
				<button
					class="nav-link active"
					id="analytics-tab-1"
					data-bs-toggle="tab"
					data-bs-target="#analytics-tab-1-pane"
					type="button"
					role="tab"
					aria-controls="analytics-tab-1-pane"
					aria-selected="true"
				>{{TypeVehicleEnum::VOITURE->translated()}}
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button
					class="nav-link"
					id="analytics-tab-2"
					data-bs-toggle="tab"
					data-bs-target="#analytics-tab-2-pane"
					type="button"
					role="tab"
					aria-controls="analytics-tab-2-pane"
					aria-selected="false"
				>{{TypeVehicleEnum::MOTO->translated()}}
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button
					class="nav-link"
					id="analytics-tab-3"
					data-bs-toggle="tab"
					data-bs-target="#analytics-tab-3-pane"
					type="button"
					role="tab"
					aria-controls="analytics-tab-3-pane"
					aria-selected="false"
				>{{TypeVehicleEnum::BUS->translated()}}
				</button>
			</li>
			<li class="nav-item" role="presentation">
				<button
					class="nav-link"
					id="analytics-tab-4"
					data-bs-toggle="tab"
					data-bs-target="#analytics-tab-4-pane"
					type="button"
					role="tab"
					aria-controls="analytics-tab-4-pane"
					aria-selected="false"
				>{{TypeVehicleEnum::TRICYCLE->translated()}}
				</button>
			</li>
		</ul>
	</div>
	<div class="tab-content" id="myTabContent">
		{{-- Premier onglet	--}}
		<div class="tab-pane fade show active" id="analytics-tab-1-pane" role="tabpanel" aria-labelledby="analytics-tab-1"
				 tabindex="0">
			<!-- Loader Section -->
			<div id="loader" class="col-12 text-center my-5">
				<x-spinner/>
			</div>
			<!-- Data Section -->
			<div id="vehicles-data" class="d-none">
				<ul class="list-group list-group-flush">
					@if($vehicles->has('Voiture'))
						@foreach($vehicles->get('Voiture') as $vehicle)
							<li class="list-group-item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="Vehicle Image"
												 style="object-fit: cover">
											<img style="width: inherit; height: inherit"
													 src="{{ Storage::url($vehicle->image?->image_path) }}"
													 onerror="this.src='{{ asset('assets/images/empty-image.png') }}'"
													 alt="{{ $vehicle->brand }}">
										</div>
									</div>
									<div class="flex-grow-1 ms-3">
										<div class="row g-1">
											<div class="col-6">
												<h6 class="mb-0">{{ $vehicle->user->getFullName() }}</h6>
												<a href="javascript:void(0);">{{ formatDateBasedOnLocale($vehicle->created_at) }}</a>
											</div>
											<div class="col-6 text-end">
												<div class="row">
													<div class="col">
														<h5 class="text-muted f-12 mb-0">
															<x-blank-link :route='route("vehicles.show-verification", $vehicle)'/>
														</h5>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</li>
						@endforeach
					@else
						<li style="list-style-type: none" class="my-3">
							<x-empty-list/>
						</li>
					@endif
				</ul>
			</div>
		</div>

		{{-- Deuxième onglet	--}}
		<div class="tab-pane fade" id="analytics-tab-2-pane" role="tabpanel" aria-labelledby="analytics-tab-2"
				 tabindex="0">
			<ul class="list-group list-group-flush">
				@if($vehicles->has('Moto'))
					@foreach($vehicles->get('Moto') as $vehicle)
						<li class="list-group-item">
							<div class="d-flex align-items-center">
								<div class="flex-shrink-0">
									<div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="Vehicle Image"
											 style="object-fit: cover">
										<img style="width: inherit; height: inherit" src="{{ Storage::url($vehicle->image?->image_path) }}"
												 onerror="this.src='{{ asset('assets/images/empty-image.png') }}'"
												 alt="{{ $vehicle->brand }}">
									</div>
								</div>
								<div class="flex-grow-1 ms-3">
									<div class="row g-1">
										<div class="col-6">
											<h6 class="mb-0">{{ $vehicle->user?->getFullName() }}</h6>
											<a href="javascript:void(0);">{{ formatDateBasedOnLocale($vehicle->created_at) }}</a>
										</div>
										<div class="col-6 text-end">
											<div class="row">
												<div class="col">
													<h5 class="text-muted f-12 mb-0">
														<x-blank-link :route='route("vehicles.show-verification", $vehicle)'/>
													</h5>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</li>
					@endforeach
				@else
					<li style="list-style-type: none" class="my-3">
						<x-empty-list/>
					</li>
				@endif
			</ul>
		</div>

		{{-- Troisième onglet	--}}
		<div class="tab-pane fade" id="analytics-tab-3-pane" role="tabpanel" aria-labelledby="analytics-tab-3"
				 tabindex="0">
			<ul class="list-group list-group-flush">
				@if($vehicles->has('Bus'))
					@foreach($vehicles->get('Bus') as $vehicle)
						<li class="list-group-item">
							<div class="d-flex align-items-center">
								<div class="flex-shrink-0">
									<div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="Vehicle Image"
											 style="object-fit: cover">
										<img style="width: inherit; height: inherit" src="{{ Storage::url($vehicle->image->image_path) }}"
												 onerror="this.src='{{ asset('assets/images/empty-image.png') }}'"
												 alt="{{ $vehicle->brand }}">
									</div>
								</div>
								<div class="flex-grow-1 ms-3">
									<div class="row g-1">
										<div class="col-6">
											<h6 class="mb-0">{{ $vehicle->user?->getFullName() }}</h6>
											<a href="javascript:void(0);">{{ formatDateBasedOnLocale($vehicle->created_at) }}</a>
										</div>
										<div class="col-6 text-end">
											<div class="row">
												<div class="col">
													<h5 class="text-muted f-12 mb-0">
														<x-blank-link :route='route("vehicles.show-verification", $vehicle)'/>
													</h5>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</li>
					@endforeach
				@else
					<li style="list-style-type: none" class="my-3">
						<x-empty-list/>
					</li>
				@endif
			</ul>
		</div>

		{{-- Troisième onglet	--}}
		<div class="tab-pane fade" id="analytics-tab-4-pane" role="tabpanel" aria-labelledby="analytics-tab-4"
				 tabindex="0">
			<ul class="list-group list-group-flush">
				@if($vehicles->has('Tricycle'))
					@foreach($vehicles->get('Tricycle') as $vehicle)
						<li class="list-group-item">
							<div class="d-flex align-items-center">
								<div class="flex-shrink-0">
									<div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="Vehicle Image"
											 style="object-fit: cover">
										<img style="width: inherit; height: inherit" src="{{ Storage::url($vehicle->image->image_path) }}"
												 onerror="this.src='{{ asset('assets/images/empty-image.png') }}'"
												 alt="{{ $vehicle->brand }}">
									</div>
								</div>
								<div class="flex-grow-1 ms-3">
									<div class="row g-1">
										<div class="col-6">
											<h6 class="mb-0">{{ $vehicle->user?->getFullName() }}</h6>
											<a href="javascript:void(0);">{{ formatDateBasedOnLocale($vehicle->created_at) }}</a>
										</div>
										<div class="col-6 text-end">
											<div class="row">
												<div class="col">
													<h5 class="text-muted f-12 mb-0">
														<x-blank-link :route='route("vehicles.show-verification", $vehicle)'/>
													</h5>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</li>
					@endforeach
				@else
					<li style="list-style-type: none" class="my-3">
						<x-empty-list/>
					</li>
				@endif
			</ul>
		</div>

	</div>
	<div class="card-footer">
		<div class="row g-2 justify-content-center">
			<div class="col-md-6 d-flex justify-content-center">
				<a href="{{ route('vehicles.unverified') }}" class="btn btn-primary d-grid"><span class="text-truncate w-100">
					{{ __("Voir la liste des véhicules")}}
				</a>
			</div>
		</div>
	</div>
</div>

