@extends('base', [
    'title' => __("Compagnies d'assurance"),
    'page_name' => $company->name,
    'breadcrumbs' => [
		[
			'text' => __("Compagnies d'assurance"),
			'url' => route('insurance-companies.index')
		],
		$company->name,
		__("Détails")
	]
])

@section("content")
	<div class="col-sm-12">
		<div class="card">

			<div class="card-body">
				<div class="table-responsive">
					<table class="table table-hover" id="vehicles-list">
						<thead>
						<tr>
							<th class="text-end">#</th>
							<th>@lang("Véhicule")</th>
							<th>@lang("Propriétaire")</th>
							<th class="text-end">@lang("Date d'émission")</th>
							<th class="text-end">@lang("Date d'expiration")</th>
							<th>@lang("statut")</th>
							<th class="text-center">Actions</th>
						</tr>
						</thead>
						<tbody>
						@foreach($vehicles as $key => $vehicle)
							<tr>
								<td class="text-end">{{++$key}}</td>
								<td>
									<div class="row">
										<div class="col-auto pe-0">
											<img
													src="{{$vehicle->getImage()?->image_path ? Storage::url($vehicle->getImage()?->image_path) : ''}}"
													alt="{{$vehicle->brand . " " . $vehicle->model}}"
													class="wid-40 rounded">
										</div>
										<div class="col">
											<h6 class="mb-1">{{$vehicle->brand . " " . $vehicle->model}}</h6>
											<p class="text-muted f-12 mb-0 text-uppercase">{{$vehicle->immatriculation}}</p>
										</div>
									</div>
								</td>

								<td>
									<div class="row">
										<div class="col-auto pe-0">
											<img src="{{Storage::url($vehicle->user->getProfilePicture())}}"
													 alt="{{$vehicle->user->getFullName()}}"
													 class="wid-40 rounded">
										</div>
										<div class="col">
											<h6 class="mb-1">{{$vehicle->user->lastname}}</h6>
											<p class="text-muted f-12 mb-0">{{$vehicle->user->firstname}} </p>
										</div>
									</div>
								</td>

								<td class="text-end">{{formatDateBasedOnLocale($vehicle->assurance->issue_date)}}</td>
								<td class="text-end">{{formatDateBasedOnLocale($vehicle->assurance->expiration_date)}}</td>

								<td>
								<span class="badge bg-light-{{ ($isActive = !$vehicle->assurance->expiration_date->isPast()) ? "success" : "danger" }} f-12">
									  @lang($isActive ? "Valide" : "Invalide")
                  </span>
								</td>
								<td class="text-end">
									<ul class="list-inline me-auto mb-0">
										<li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="{{__("Détails")}}">
											<a href="{{route("vehicles.show", $vehicle)}}"
												 class="avtar avtar-xs btn-link-secondary btn-pc-default">
												<i class="ti ti-eye f-18"></i>
											</a>
										</li>
									</ul>
								</td>
							</tr>
						@endforeach
						</tbody>
					</table>
					{{ $vehicles->links() }}
				</div>
			</div>
		</div>
	</div>
@endsection

@section("script")
	<script src="{{asset("assets/js/plugins/simple-datatables.js")}}"></script>
	<script>
		const config = {
			sortable: false,
			perPage: 0, // Désactive la pagination
			perPageSelect: false, // Supprime le sélecteur de nombre d'éléments par page
			pagination: false, // Désactive complètement la pagination
			labels: {
				info: "" // Supprime le texte d'information sur les entrées affichées
			}
		};
		new simpleDatatables.DataTable('#vehicles-list', config);
	</script>
@endsection
