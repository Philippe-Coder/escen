@php use App\Enums\TypeTrajetEnum; @endphp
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
						data-bs-target="#trajet-stats-tab-1-pane"
						type="button"
						role="tab"
						aria-controls="analytics-tab-1-pane"
						aria-selected="true"
						onclick="getTrajets('{{TypeTrajetEnum::ONEWAY->value}}', 1)"
					>{{TypeTrajetEnum::ONEWAY->translated()}}
					</button>
				</li>
				<li class="nav-item" role="presentation">
					<button
						class="nav-link"
						id="analytics-tab-2"
						data-bs-toggle="tab"
						data-bs-target="#trajet-stats-tab-2-pane"
						type="button"
						role="tab"
						aria-controls="analytics-tab-2-pane"
						aria-selected="false"
						onclick="getTrajets('{{TypeTrajetEnum::RETURN->value}}', 2)"
					>{{TypeTrajetEnum::RETURN->translated()}}
					</button>
				</li>
				<li class="nav-item" role="presentation">
					<button
						class="nav-link"
						id="analytics-tab-3"
						data-bs-toggle="tab"
						data-bs-target="#trajet-stats-tab-3-pane"
						type="button"
						role="tab"
						aria-controls="analytics-tab-3-pane"
						aria-selected="false"
						onclick="getTrajets('{{TypeTrajetEnum::ROUND_TRIP->value}}', 3)"
					>{{TypeTrajetEnum::ROUND_TRIP->translated()}}
					</button>
				</li>
			</ul>
		</div>
		<div class="tab-content" id="myTabContent">
			{{-- Premier onglet	--}}
			<div class="tab-pane active" id="trajet-stats-tab-1-pane" role="tabpanel" aria-labelledby="analytics-tab-1"
					 tabindex="0">

				{{-- Empty data --}}
				<div id="trajet-data-not-found-1" class="mt-3 d-none">
					<div class="alert alert-warning rounded-0 text-center" role="alert">
						{{__("Aucune donnée n'a été trouvée pour aujourd'hui")}}
					</div>
				</div>

				<div id="loader-1" class="col-12 text-center my-5">
					<button class="btn btn-primary lh-1" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status"></span>
						{{ __("Loading") }}...
					</button>
				</div>

				<!-- Data Section -->
				<div id="trajets-data-1" class="d-none">
					<ul class="list-group list-group-flush" id="trajets-list-1">
					</ul>
				</div>
			</div>

			{{-- Deuxième onglet	--}}
			<div class="tab-pane fade" id="trajet-stats-tab-2-pane" role="tabpanel" aria-labelledby="analytics-tab-2"
					 tabindex="0">
				{{-- Empty data --}}
				<div id="trajet-data-not-found-2" class="mt-3 d-none">
					<div class="alert alert-warning rounded-0 text-center" role="alert">
						{{__("Aucune donnée n'a été trouvée pour aujourd'hui")}}
					</div>
				</div>

				<div id="loader-2" class="col-12 text-center my-5">
					<button class="btn btn-primary lh-1" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status"></span>
						{{ __("Loading") }}...
					</button>
				</div>

				<!-- Data Section -->
				<div id="trajets-data-2" class="d-none">
					<ul class="list-group list-group-flush" id="trajets-list-2">
					</ul>
				</div>
			</div>

			{{-- Troisième onglet	--}}
			<div class="tab-pane fade" id="trajet-stats-tab-3-pane" role="tabpanel" aria-labelledby="analytics-tab-3"
					 tabindex="0">
				{{-- Empty data --}}
				<div id="trajet-data-not-found-3" class="mt-3 d-none">
					<div class="alert alert-warning rounded-0 text-center" role="alert">
						{{__("Aucune donnée n'a été trouvée pour aujourd'hui")}}
					</div>
				</div>

				<div id="loader-3" class="col-12 text-center my-5">
					<button class="btn btn-primary lh-1" type="button" disabled>
						<span class="spinner-border spinner-border-sm" role="status"></span>
						{{ __("Loading") }}...
					</button>
				</div>

				<!-- Data Section -->
				<div id="trajets-data-3" class="d-none">
					<ul class="list-group list-group-flush" id="trajets-list-3">
					</ul>
				</div>
			</div>
		</div>

		<div class="card-footer">
			<div class="row g-2 justify-content-center">
				<div class="col-md-6 d-flex justify-content-center">
					<div class="d-grid">
						<a href="{{ route('trips.index') }}" class="btn btn-primary d-grid"><span class="text-truncate w-100">
							{{__("Voir tous les trajets")}}
						</a></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
