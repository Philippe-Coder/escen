@php use Illuminate\Support\Facades\Storage; @endphp
<div class="tab-pane fade" id="pills-profile" role="tabpanel" tabindex="0">
	<div class="row">

		@foreach($trajets as $key => $trajet)
			<div class="col-md-6 col-xxl-4">
				<div class="pc-component">
					<div class="card mb-3">
						<img class="img-fluid card-img-top" src="{{ Storage::url($trajet->activity?->image->image_path ?? "") }}"
								 onerror="this.src='{{ asset("assets/images/empty-image.png") }}'"
								 alt="Card image cap">
						<div class="card-body">
							<h5 class="card-title">@lang('Initiateur'): {{ $trajet->initiator->getFullName() }}</h5>
							<p class="card-text">
								@lang('Véhicule'): {{ $trajet->vehicle->brand }}, <br>@lang('Modèle'): {{ $trajet->vehicle->model }},
								<br>@lang('Immatriculation'): {{ $trajet->vehicle->immatriculation }}
							</p>
							<p class="card-text"><small class="text-muted">
									@lang('Date de publication'): {{ formatDatetimeBasedOnLocale($trajet->created_at)}}
								</small></p>
						</div>
					</div>
				</div>
			</div>
		@endforeach

	</div>
</div>
