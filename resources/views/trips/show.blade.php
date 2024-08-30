@extends('base', [
	'title' => __('Détail du trajet'),
	'page_name' => __('Détail du trajet'),
	'breadcrumbs' => [
		[
			'text' => __('Trajets'),
			'url' => route('trips.index')
		],
		__('Liste')
	]
])


@section('content')
<div class="col-sm-12">
	<div class="card">
	  <div class="card-body">
		<div class="row">
		  <div class="col-md-6">
			<div class="sticky-md-top product-sticky">
			  <div id="carouselExampleCaptions" class="carousel slide ecomm-prod-slider" data-bs-ride="carousel">
				<div class="carousel-inner bg-light rounded position-relative">
				  <div class="card-body position-absolute end-0 top-0">
					</div>
				  <div class="carousel-item active">
					<img src="{{ Storage::url($trajet->vehicle->getImage()->image_path) }}" class="d-block w-100" alt="Product images" />
				  </div>
				  </div>
				</div>
			  </div>
		  </div>
		  <div class="col-md-6">
			<h5 class="my-3">{{ $trajet->vehicle->brand . ' ' . $trajet->vehicle->immatriculation }}</h5>
			<h5 class="mt-4 mb-3">{{ __("Infos du trajet") }}</h5>
			<div class="offer-check-block">
			  <div class="offer-check border rounded p-3">
				<div class="form-check">
				<label class="form-check-label d-block" >
					<span class="h6 mb-0 d-block">{{ __("Heure de départ")}}</span>
					<span class="text-muted offer-details"
					>{{ $trajet->departure_time->translatedFormat(' H:i') }}</span>
				</label>
				</div>
			  </div>
			  <div class="offer-check border rounded p-3">
				<div class="form-check">
				    <label class="form-check-label d-block" >
					<span class="h6 mb-0 d-block">{{ __("Heure d'arrivée")}}</span>
					<span class="text-muted offer-details"
					  >17h45</span
					>
					</label>
				</div>
			  </div>
			  <div class="offer-check border rounded p-3">
				<div class="form-check">
				   <label class="form-check-label d-block" >
					<span class="h6 mb-0 d-block">('{{ __("Nbre de Passagers")}}</span>
					<span class="text-muted offer-details"
					  >{{ $trajet->accepted_reservations_count }}</span
					>
				   </label>
				</div>
			  </div>
			</div>
			<h5 class="mt-4 mb-3 f-w-500">{{__("A propos de l'activité")}}</h5>
			<ul>
			  <li class="mb-2">('Nom')}} : {{$trajet->activity->name}}</li>
			  <li class="mb-2">('Date')}} : {{ formatDateBasedOnLocale($trajet->activity->date) }}</li>
			  <li class="mb-2">('Lieu')}} : {{ ($trajet->activity->location->name) }}</li>
			</ul>

			<h5 class="mt-4 mb-3 f-w-500">{{ __("Infos du conducteur")}}</h5>
			<ul>
			  <li class="mb-2">{{__('Nom')}} : {{$trajet->initiator->getFullName()}}&nbsp;
				<a href="{{ route('app-users.show', $trajet->vehicle->user) }}"><i class="ph-duotone ph-arrow-square-out"></i></a>
			  </li>
			</ul>

			<h5 class="mt-4 mb-3 f-w-500">{{ __("Infos des passagers")}}</h5>
            <ul>
				
				@foreach ($passagersAcceptes as $key =>$participant)
				<li class="mb-2">
				
					{{ __('Nom ')}}: {{ $participant[$key] }}
				</li>
			@endforeach
           </ul>


						
		  </div>
		</div>
	  </div>
	</div>
</div>

@endsection
