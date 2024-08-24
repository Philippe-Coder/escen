@php use App\Enums\TypeVehicleEnum;use Illuminate\Support\Facades\Storage; @endphp
@php  @endphp
<div class="col-md-6">
	<div class="card">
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
			</ul>
		</div>
		<div class="tab-content" id="myTabContent">
			{{-- Premier onglet	--}}
			<div class="tab-pane fade show active" id="analytics-tab-1-pane" role="tabpanel" aria-labelledby="analytics-tab-1" tabindex="0">
				<!-- Loader Section -->
				<div id="loader" class="col-12 text-center my-5">
					<button class="btn btn-primary lh-1" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status"></span>
						{{ __("Loading") }}...
					</button>
				</div>
			
				<!-- Data Section -->
				<div id="vehicles-data" class="d-none">
					<ul class="list-group list-group-flush">
						@foreach($vehicles as $vehicle)
							<li class="list-group-item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="Vehicle Image" style="object-fit: cover">
											@if($vehicle->images->isNotEmpty())
												<img style="width: inherit; height: inherit" src="{{ Storage::url($vehicle->images->first()->image_path) }}" alt="{{ $vehicle->brand }}">
											@else
												<div class="avtar avtar-s border">{{ $vehicle->brand }}</div>
											@endif
										</div>
									</div>
									<div class="flex-grow-1 ms-3">
										<div class="row g-1">
											<div class="col-6">
												<h6 class="mb-0">{{ $vehicle->brand }} {{ $vehicle->immatriculation }}</h6>
												
											</div>
											<div class="col-6 text-end">
												<p class="text-success mb-0">{{ __("En attente") }}</p>
											</div>
										</div>
									</div>
								</div>
							</li>
						@endforeach
					</ul>
				</div>
			</div>
			
			

			{{-- Deuxième onglet	--}}
			
			{{-- Troisième onglet	--}}
			<div class="tab-pane fade" id="analytics-tab-3-pane" role="tabpanel" aria-labelledby="analytics-tab-3"
					 tabindex="0">
				<div class="col-12 text-center my-5">
					<button class="btn btn-primary lh-1" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status"></span>
						{{ __("Loading") }}...
					</button>
				</div>
			</div>
		</div>
		<div class="card-footer">
			<div class="row g-2 justify-content-center">
				<div class="col-md-6 d-flex justify-content-center">
					<a href="{{ route('vehicles.temporally-rejected', $vehicle) }}" class="btn btn-primary d-grid" ><span class="text-truncate w-100">
							{{ __('Voir la liste des vehicules ') }}
					</a></span>
				</div>
			</div>
		</div>
	</div>
</div>