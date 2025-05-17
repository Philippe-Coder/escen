@php use App\Enums\ActivityScopesEnum;use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
	'title' => __("Détails d'une activité"),
	'page_name' => __("Détails d'une activité"),
	'breadcrumbs' => [
		__('Activités') => [
			'url' => route('activities.index'),
			'text' => __('Activités')
		],
		$activity->name,
		__('Détails')
	]
])

@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route('activities.edit', $activity) }}" class="btn btn-primary">
				{{__('Modifier')}}
			</a>

			<button class="btn btn-danger" onclick="showDeleteModal('{{ route('activities.destroy', $activity  ) }}')">
				{{__('Supprimer')}}
			</button>
		</div>

		<div class="card-body row">

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nom de l\'activité')" for="name" required="0"/>
				<input class="form-control" id="name" placeholder="{{ __('ICC LOMÉ') }}"
							 value="{{ ( $activity->name) }}" readonly>
			</div>

			<div class="form-group col-md-6 col-lg-3">
				<x-forms.label :content="__('Date et heure de début de l\'activité')" for="date" required="0"/>
				<input class="form-control" id="date"
							 value="{{ ( $activity->date->translatedFormat('dS M Y Ha:i')) }}" readonly>
			</div>
			<div class="form-group col-md-6 col-lg-3 ">
				<x-forms.label :content="__('Date et heure de fin de l\'activité')" for="end_datetime" required="0"/>
				<input class="form-control" id="end_datetime"
							 value="{{ ( $activity->end_datetime?->translatedFormat('dS M Y Ha:i')) }}" readonly>
			</div>

			<div class="form-group col-md-6 col-lg-3">
				<x-forms.label :content="__('Lieu de tenu l\'activité')" for="location" required="0"/>
				<input class="form-control" id="location"
							 value="{{ ( $activity->location->name) }}" readonly>
			</div>

			<div class="form-group col-md-6 col-lg-3">
				<x-forms.label :content="__('Salle')" for="room" required="0"/>
				<input class="form-control" id="room"
							 value="{{ ( $activity->room?->name ?? '-') }}" readonly>
			</div>

			<div class="form-group mb-3 col-md-6">
				<label class="col-sm-3 text-start col-form-label pt-0">Type</label>
				<div class="col-12 row">
					<div class="col-6">
						<div class="form-check form-check-inline">
							<input class="form-check-input" name="types[]" type="checkbox"
										 @checked(old('is_in_person', $activity->is_in_person))  value="in_person" id="in-person"
										 disabled>
							<label class="form-check-label" for="in-person"> @lang("En présentiel") </label>
						</div>
					</div>
					<div class="col-6">
						<div class="form-check form-check-inline">
							<input class="form-check-input" name="types[]" type="checkbox"
										 @checked(old('is_online', $activity->is_online)) value="online" id="online" disabled>
							<label class="form-check-label" for="online"> @lang("En ligne") </label>
						</div>
					</div>
				</div>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Lien Youtube de l\'activité')" for="youtube" required="0"/>
				<div class="input-group">
					<input type="text" name="youtube" id="youtube" class="form-control" aria-label="youtube"
								 aria-describedby="youtube" value="{{ $link = $activity->youtube }}" readonly>
					@if($link)
						<span class="input-group-text cursor-pointer" id="youtube">
							<x-blank-link :route="$link" blank class="ph-duotone ph-youtube-logo"/>
						</span>
					@endif
				</div>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Lien Facebook de l\'activité')" for="facebook" required="0"/>
				<div class="input-group">
					<input type="text" name="facebook" id="facebook" class="form-control" aria-label="facebook"
								 aria-describedby="facebook" value="{{ $link =$activity->facebook }}" readonly>
					@if($link)
						<span class="input-group-text 'cursor-pointer" id="facebook"
									onclick="window.location.href = '{{$activity->facebook}}'">
							<x-blank-link :route="$link" blank class="ph-duotone ph-facebook-logo"/>
					</span>
					@endif
				</div>
			</div>

			<div class="form-group col-md-4">
				<x-forms.label :content="__('Lien Instagram de l\'activité')" for="instagram" required="0"/>
				<div class="input-group">
					<input type="text" name="instagram" id="instagram" class="form-control" aria-label="instagram"
								 aria-describedby="instagram" value="{{ $link = $activity->instagram }}" readonly>
					@if($link)
						<span class="input-group-text cursor-pointer" id="instagram">
							<x-blank-link :route="$link" blank class="ph-duotone ph-instagram-logo"/>
						</span>
					@endif
				</div>
			</div>

			<div class="col-md-6">
				@if($activity->departments->isNotEmpty() or $activity->impactFamilies->isNotEmpty())
					<div class="accordion card" id="accordionExample">
						@foreach($activity->activityables->groupBy('activityable_type') as $key => $type)
							<div class="accordion-item">
								<h2 class="accordion-header" id="heading-{{$sluggedKey = str($key)->slug()}}">
									<button class="accordion-button" type="button" data-bs-toggle="collapse"
													data-bs-target="#collapse-{{$sluggedKey}}"
													aria-expanded="{{ $loop->first ? 'true' : 'false'}}" aria-controls="collapse-{{$sluggedKey}}">
										{{($prettyKey = ActivityScopesEnum::tryFrom($key))->getName()}}
									</button>
								</h2>

								<div id="collapse-{{$sluggedKey}}" class="accordion-collapse collapse {{ $loop->first ? 'show' : ''}}"
										 aria-labelledby="heading-{{$sluggedKey}}"
										 data-bs-parent="#accordionExample">
									<div class="accordion-body">
										<div class="table-responsive table-hover">
											<table class="table mb-0 border-0">
												<thead hidden="">
												<tr>
													<th>MEMBER</th>
													<th class="text-end">STATUS</th>
													<th></th>
												</tr>
												</thead>
												<tbody>
												@forelse($type as $scope)
													@php($scope = $scope->activityable)
													<tr>
														<td>
															<div class="row">
																<div class="col">
																	<h5 class="mb-0">{{ $scope->name }}</h5>
																	<p class="text-muted f-12 mb-0">{{ $scope->leader?->getFullName() }}</p>
																</div>
															</div>
														</td>
														<td class="text-end">
															<a href="{{ $prettyKey->asRoute($scope) }}" class="avtar avtar-s btn-link-secondary">
																<i class="ti ti-external-link f-18"></i>
															</a>
														</td>
													</tr>
												@empty
													<x-empty-table/>
												@endforelse
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						@endforeach
					</div>
				@else
					<x-forms.label :content="__('Portée de l\'activité')" for="scope" required="0"/>
					<div type="text" id="scope" class="form-control">@lang("Toute le campus"): {{ $activity->church->name }}</div>
				@endif
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Description de l\'activité')" for="content" required="0"/>
				<div class="form-control" id="content" readonly>{!! $activity->content !!}</div>
			</div>

			<div class="col-md-6 mb-3">
				<div id="map" style="height: 400px;" class="rounded"></div>
			</div>

			@if($path = $activity->image?->image_path)
				<div class="col-md-6">
					<div class="card bg-dark" data-lightbox="{{ Storage::url($path) }}">
						<img class="img-fluid card-img" src="{{Storage::url($path)}}" alt="Card image">
						<div class="card-img-overlay">
						</div>
					</div>
				</div>
			@endif

		</div>
		<div class="card-footer text-end">
			<a href="{{ route('activities.edit', $activity) }}" class="btn btn-primary">
				{{__('Modifier')}}
			</a>

			<button class="btn btn-danger" onclick="showDeleteModal('{{ route('activities.destroy', $activity  ) }}')">
				{{__('Supprimer')}}
			</button>
		</div>
	</div>

	@include('partials._light-box-modal')
@endsection

@section('script')
	<script>
		try {
			const latitude = {{ $activity->location->getLatitude() }};
			const longitude = {{ $activity->location->getLongitude() }};

			let map = L.map('map').setView([latitude, longitude], 13);

			L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
				maxZoom: 19,
				attribution: '© OpenStreetMap'
			}).addTo(map);

			L.marker([latitude, longitude], {
				icon: L.icon({
					iconUrl: '{{ asset('assets/images/location-icon.png') }}',
					iconSize: [50, 50],
					iconAnchor: [22, 50],
					popupAnchor: [-3, -50]
				})
			}).addTo(map)
				.bindPopup('{{ $activity->location->name }}')
				.openPopup();

		} catch (e) {
			let errorMessage = '@lang("Une erreur est survenue lors du chargement de la carte")';
			notify('Oups', errorMessage, 'danger', '{{asset("assets/images/notification/danger.png")}}', 0);
		}

		var lightboxModal = new bootstrap.Modal(document.getElementById('lightboxModal'));
		var elem = document.querySelectorAll('[data-lightbox]');
		for (var j = 0; j < elem.length; j++) {
			elem[j].addEventListener('click', function () {
				var images_path = event.target;
				if (images_path.tagName == 'DIV') {
					images_path = images_path.parentNode;
				}
				if (images_path.tagName == 'I') {
					images_path = images_path.parentNode.parentNode;
				}
				var recipient = images_path.getAttribute('data-lightbox');

				var image = document.querySelector('.modal-image');
				if (recipient === null) return;
				image.setAttribute('src', recipient);
				lightboxModal.show();
			});
		}

		function removeClassByPrefix(node, prefix) {
			for (let i = 0; i < node.classList.length; i++) {
				let value = node.classList[i];
				if (value.startsWith(prefix)) {
					node.classList.remove(value);
				}
			}
		}
	</script>

@endsection

@section('style')
	<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
	<script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
	<style>
		.cursor-pointer:hover {
			cursor: pointer;
		}
	</style>
@endsection

