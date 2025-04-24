@php use App\Models\{Church,Department,ImpactFamily}@endphp
@extends("base", [
	'breadcrumbs' => [
		'text' => __('Mon compte'),
		__('parcours')
	],
	"page_name" => __("Parcours"),
	"title" => __("Parcours")
])

@section("content")
	<h2>{{ $star->getFullName() }}</h2>
	<h1>Historique de parcours en tant que STAR</h1>

	<div class="timeline">
		@forelse($star->historicals as $key => $historical)
			<!--first-->
			<div class="timeline__event  animated fadeInUp delay-3s timeline__event--type{{($key % 3)+1}}">
				<div class="timeline__event__icon ">

				</div>
				<div class="timeline__event__date text-center">
					{{ formatDateBasedOnLocale($historical->created_at) }}
					<br> - <br>
					{{ $historical->updated_at ? formatDateBasedOnLocale($historical->updated_at) : __("À ce jour")  }}
				</div>
				<div class="timeline__event__content ">
					<div class="timeline__event__title">
						{{ $historical->historical_code ?? $historical->historical_name }}
					</div>
					<div class="timeline__event__description">
						<p>
							Affectation
							<strong>
								@switch($historical->historical_type)
									@case(Department::class)
										{{ __("au département", ['data' => $historical->historical_name]) }}
										@break
									@case(ImpactFamily::class)
										{{__("à la famille d'impact", ['data' => $historical->historical_name])}}
										@break
									@default
										{{__("au campus", ['data' => $historical->historical_name])}}
								@endswitch
							</strong>
							@unless($historical->historical_type === Church::class)
								@lang("du campus") <strong>{{ $historical->church_name }}</strong>
							@endunless
						</p>
					</div>
				</div>
			</div>
		@empty
			<div class="alert alert-danger text-center" role="alert">@lang("Aucune données à afficher")</div>
		@endforelse

	</div>
@endsection

<link rel="stylesheet" href="{{ asset("assets/css/timeline/style.css") }}">
<link rel="stylesheet" href="{{ asset("assets/css/timeline/animate.min.css") }}">
