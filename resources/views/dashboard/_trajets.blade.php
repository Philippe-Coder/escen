@php use App\Enums\TypeTrajetEnum;use Illuminate\Support\Facades\Storage; @endphp
@php  @endphp
<div class="col-md-6">
	<div class="card">
		<div class="card-body border-bottom pb-0">
			<div class="d-flex align-items-center justify-content-between">
				<h5 class="mb-0">{{__("Trajets du jour")}}</h5>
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
					>{{TypeTrajetEnum::ONEWAY->translated()}}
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
					>{{TypeTrajetEnum::RETURN->translated()}}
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
					>{{TypeTrajetEnum::ROUND_TRIP->translated()}}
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
				<div id="trajets-data" class="d-none">
					<ul class="list-group list-group-flush">
						@foreach($trajets as $trajet)
							<li class="list-group-item">
								<div class="d-flex align-items-center">
									<div class="flex-shrink-0">
										<div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="143 Posts" style="object-fit: cover">
											<img style="width: inherit; height: inherit" src="{{ Storage::url($trajet->activity->images->first()->image_path) }}">
										</div>
									</div>
									<div class="flex-grow-1 ms-3">
										<div class="row g-1">
											<div class="col-6">
												<h6 class="mb-0">{{ $trajet->initiator->getFullName() }}</h6>
												<p class="text-muted mb-0"><small>{{ $trajet->activity->name }}</small></p>
											</div>
											<div class="col-6 text-end">
												<h6 class="mb-1">{{ formatDateBasedOnLocale($trajet->created_at, 'dS M Y') }}</h6>
												<p class="text-success mb-0">{{ __("Demandes") . ': '. $trajet->reservations->count() }}</p>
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
			<div class="tab-pane fade" id="analytics-tab-2-pane" role="tabpanel" aria-labelledby="analytics-tab-2"
					 tabindex="0">
				<ul class="list-group list-group-flush">
					@foreach($trajets as $trajet)
						<li class="list-group-item">
							<div class="d-flex align-items-center">
								<div class="flex-shrink-0">
									<div class="avtar avtar-s border" data-bs-toggle="tooltip" data-bs-title="143 Posts"
											 style="object-fit: cover">
										<img style="width: inherit; height: inherit"
												 src="{{ Storage::url($trajet->activity->images->first()->image_path) }}">
									</div>
								</div>
								<div class="flex-grow-1 ms-3">
									<div class="row g-1">
										<div class="col-6">
											<h6 class="mb-0">{{ $trajet->initiator->getFullName() }}</h6>
											<p class="text-muted mb-0"><small>{{ $trajet->activity->name }}</small></p>
										</div>
										<div class="col-6 text-end">
											<h6 class="mb-1">{{ formatDateBasedOnLocale($trajet->created_at, 'dS M Y') }}</h6>
											<p class="text-success mb-0">{{ __("Demandes") . ': '. $trajet->reservations->count() }}</p>
										</div>
									</div>
								</div>
							</div>
						</li>
					@endforeach
				</ul>
			</div>

			{{-- Troisième onglet	--}}
			



			
		<div class="card-footer">
			<div class="row g-2">
				<div class="col-md-6">
					<div class="d-grid">
						<button class="btn btn-outline-secondary d-grid"
						><span class="text-truncate w-100">View all Transaction History</span></button
						>
					</div>
				</div>
				<div class="col-md-6">
					<div class="d-grid">
						<button class="btn btn-primary d-grid"><span class="text-truncate w-100">Create new Transaction</span>
						</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

