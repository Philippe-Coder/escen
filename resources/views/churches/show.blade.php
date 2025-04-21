@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
	'title' => __("Détails d'une église"),
	'page_name' => __("Détails d'une église"),
	'breadcrumbs' => [
		__('Églises') => [
			'url' => route('churches.index'),
			'text' => __('Églises')
		],
		$church->name,
		__('Détails')
	]
])

@section('content')

	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route('churches.edit', $church) }}" class="btn btn-primary">
				{{ __('Modifier')}}
			</a>

			<button class="btn btn-danger" onclick="showDeleteModal('{{ route('churches.destroy', $church  ) }}')">
				{{ __('Supprimer')}}
			</button>
		</div>

		<div class="card-body row">
			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nom de l\'église')" for="name" required="0"/>
				<input class="form-control" id="name" placeholder="ICC LOMÉ"
							 value="{{ $church->name }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nom du Responsable')" for="name" required="0"/>
				<input class="form-control" id="name"
							 value="{{ $church->responsable?->getFullName() ?? "--" }}" readonly>
				<x-forms.error key="name"/>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Adresse mail de l\'église')" for="email" required="0"/>
				<input class="form-control" id="email"
							 value="{{ $church->email }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Numéro de téléphone l\'église')" for="phone" required="0"/>
				<input class="form-control" id="phone"
							 value="{{ $church->phone }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Adresse l\'église')" for="address" required="0"/>
				<input class="form-control" id="address"
							 value="{{ $church->address }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nombre de STARs')" for="stars_count" required="0"/>
				<input class="form-control" id="stars_count"
							 value="{{ $church->stars_count }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Nombre d\'utilisateurs')" for="members_count" required="0"/>
				<input class="form-control" id="members_count"
							 value="{{ $church->members_count }}" readonly>
			</div>
			<div class="form-group col-md-4">
				<x-forms.label :content="__('Nombre de familles d\'impact')" for="impact_families_count" required="0"/>
				<input class="form-control" id="members_count"
							 value="{{ $church->impactFamilies_count }}" readonly>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Nombre de départements')" for="departments_count" required="0"/>
				<input class="form-control" id="departments_count"
							 value="{{ $church->departments_count }}" readonly>
			</div>

			<div class="accordion accordion-flush mt-3" id="activities-accordion">
				<div class="accordion-item">
					<h2 class="accordion-header" id="flush-heading-members">
						<button class="accordion-button" type="button" data-bs-toggle="collapse"
										data-bs-target="#flush-collapse-members" aria-expanded="false"
										aria-controls="flush-collapse-members">
							{{__("Simples membres")}}
						</button>
					</h2>
					<div id="flush-collapse-members" class="accordion-collapse collapse pt-3"
							 aria-labelledby="flush-heading-members"
							 data-bs-parent="#activities-accordion">
						<div class="table-responsive">
							<table class="table table-hover" id="members-list">
								<thead>
								<tr>
									<th class="text-end">#</th>
									<th>@lang("Nom & prénoms")</th>
									<th>@lang("Département")</th>
									<th class="text-end">@lang("Famille d'impact")</th>
									<th class="text-end">@lang("Création de compte")</th>
									<th>@lang("statut")</th>
									<th class="text-center">Actions</th>
								</tr>
								</thead>
								<tbody>
								@foreach($members as $key => $member)
									<tr>
										<td class="text-end">{{++$key}}</td>
										<td>
											<div class="row">
												<div class="col-auto pe-0">
													<img src="{{Storage::url($member->getProfilePicture())}}" alt="{{$member->getFullName()}}"
															 class="wid-40 rounded">
												</div>
												<div class="col">
													<h6 class="mb-1">{{$member->lastname}}</h6>
													<p class="text-muted f-12 mb-0">{{$member->firstname}} </p>
												</div>
											</div>
										</td>
										<td>
											<div class="list-inline-item align-bottom" data-bs-toggle="tooltip"
													 title="{{$member->department?->name}}">
												{{$member->department?->acronym ?? "--"}}
											</div>
										</td>
										<td>
											<div class="list-inline-item align-bottom" data-bs-toggle="tooltip"
													 title="{{$member->impactFamily?->name}}">
												{{$member->impactFamily?->name ?? "--"}}
											</div>
										</td>
										<td class="text-end">{{formatDateBasedOnLocale($member->created_at)}}</td>
										<td>
								<span class="badge bg-light-{{ $member->admin_id ? "success" : "danger" }} f-12">
									  @lang($member->admin_id ? "Valide" : "Invalide")
                  </span>
										</td>
										<td class="text-end">
											<ul class="list-inline me-auto mb-0">
												<li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="{{__("Détails")}}">
													<a href="{{route("app-users.show", $member)}}"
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
							{{ $members->links() }}
						</div>
					</div>
				</div>

				<div class="accordion-item">
					<h2 class="accordion-header" id="flush-heading-admins">
						<button class="accordion-button" type="button" data-bs-toggle="collapse"
										data-bs-target="#flush-collapse-admins" aria-expanded="false"
										aria-controls="flush-collapse-admins">
							{{__("STAR.e")}}
						</button>
					</h2>
					<div id="flush-collapse-admins" class="accordion-collapse collapse pt-3"
							 aria-labelledby="flush-heading-admins"
							 data-bs-parent="#activities-accordion">
						<div class="table-responsive">
							<table class="table table-hover" id="admins-list">
								<thead>
								<tr>
									<th class="text-end">#</th>
									<th>@lang("Nom & prénoms")</th>
									<th>@lang("Département")</th>
									<th class="text-end">@lang("Famille d'impact")</th>
									<th class="text-end">@lang("Création de compte")</th>
									<th class="text-center">Actions</th>
								</tr>
								</thead>
								<tbody>
								@foreach($stars as $key => $star)
									<tr>
										<td class="text-end">{{++$key}}</td>
										<td>
											<div class="row">
												<div class="col">
													<h6 class="mb-1">{{$star->lastname}}</h6>
													<p class="text-muted f-12 mb-0">{{$star->firstname}} </p>
												</div>
											</div>
										</td>
										<td>
											<div class="list-inline-item align-bottom" data-bs-toggle="tooltip"
													 title="{{$star->department?->name}}">
												{{$star->department?->acronym ?? "--"}}
											</div>
										</td>
										<td>
											<div class="list-inline-item align-bottom" data-bs-toggle="tooltip"
													 title="{{$star->impactFamily?->name}}">
												{{$star->impactFamily?->name ?? "--"}}
											</div>
										</td>
										<td class="text-end">{{formatDateBasedOnLocale($star->created_at)}}</td>
										<td class="text-end">
											<ul class="list-inline me-auto mb-0">
												<li class="list-inline-item align-bottom" data-bs-toggle="tooltip" title="{{__("Détails")}}">
													<a href="{{route("stars.show", $star)}}"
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
							{{ $stars->links() }}
						</div>
					</div>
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
		new simpleDatatables.DataTable('#members-list', config);
		new simpleDatatables.DataTable('#admins-list', config);
	</script>
@endsection
