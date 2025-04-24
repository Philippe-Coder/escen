@php use App\Models\Church;use App\Models\Department;use App\Models\ImpactFamily; @endphp
@extends("base", [
	'breadcrumbs' => [],
	"page_name" => ""
])

@section("content")
	<h2>{{ $star->getFullName() }}</h2>
	<h1>Historique de parcours en tant que STAR</h1>

	<div class="timeline">
		{{--		@dd($star->historicals)--}}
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
		@endforelse

		{{--
				<!--first-->
				<div class="timeline__event  animated fadeInUp delay-3s timeline__event--type1">
					<div class="timeline__event__icon ">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date text-center">
						September 1985 <br> - <br> Aujourd'hui
					</div>
					<div class="timeline__event__content ">
						<div class="timeline__event__title">
							Super Mario Brothers
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores,
								accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem
								in!</p>
						</div>
					</div>
				</div>

				<!--second-->

				<div class="timeline__event animated fadeInUp delay-2s timeline__event--type2">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						June 1986
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Bros: The Lost Levels
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores,
								accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem
								in!</p>
						</div>
					</div>
				</div>

				<!--third-->

				<div class="timeline__event animated fadeInUp delay-1s timeline__event--type3">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						October 1988
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Bros. 2
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores,
								accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem
								in!</p>
						</div>

					</div>
				</div>
		--}}

		{{--
				<!--forth-->

				<div class="timeline__event animated fadeInUp timeline__event--type1">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						October 1988
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Bros. 3
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--first-->
				<div class="timeline__event  animated fadeInUp delay-3s timeline__event--type1">
					<div class="timeline__event__icon ">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						April 1989
					</div>
					<div class="timeline__event__content ">
						<div class="timeline__event__title">
							Super Mario Land
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--second-->

				<div class="timeline__event animated fadeInUp delay-2s timeline__event--type2">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						November 1990
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario World
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--third-->

				<div class="timeline__event animated fadeInUp delay-1s timeline__event--type3">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						October 1992
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Land: 6 Golden Coins
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>

					</div>
				</div>

				<!--forth-->

				<div class="timeline__event animated fadeInUp timeline__event--type1">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						August 1995
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario World 2: Yoshi's Island
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--first-->
				<div class="timeline__event  animated fadeInUp delay-3s timeline__event--type1">
					<div class="timeline__event__icon ">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						June 1996
					</div>
					<div class="timeline__event__content ">
						<div class="timeline__event__title">
							Super Mario 64
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--second-->

				<div class="timeline__event animated fadeInUp delay-2s timeline__event--type2">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						July 2002
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Sunshine
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--third-->

				<div class="timeline__event animated fadeInUp delay-1s timeline__event--type3">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						May 2006
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							New Super Mario Bros
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>

					</div>
				</div>

				<!--forth-->

				<div class="timeline__event animated fadeInUp timeline__event--type1">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						November 2007
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Galaxy
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--first-->
				<div class="timeline__event  animated fadeInUp delay-3s timeline__event--type1">
					<div class="timeline__event__icon ">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						November 2009
					</div>
					<div class="timeline__event__content ">
						<div class="timeline__event__title">
							New Super Mario Bros. Wii
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--second-->

				<div class="timeline__event animated fadeInUp delay-2s timeline__event--type2">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						May 2010
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Galaxy 2
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--third-->

				<div class="timeline__event animated fadeInUp delay-1s timeline__event--type3">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						November 2011
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario 3D Land
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>

					</div>
				</div>

				<!--forth-->

				<div class="timeline__event animated fadeInUp timeline__event--type1">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						July 2012
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							New Super Mario Bros 2
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--first-->
				<div class="timeline__event  animated fadeInUp delay-3s timeline__event--type1">
					<div class="timeline__event__icon ">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						November 2012
					</div>
					<div class="timeline__event__content ">
						<div class="timeline__event__title">
							New Super Mario Bros. U
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--second-->

				<div class="timeline__event animated fadeInUp delay-2s timeline__event--type2">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						November 2013
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario 3D World
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--third-->

				<div class="timeline__event animated fadeInUp delay-1s timeline__event--type3">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						September 2015
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Maker
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>

					</div>
				</div>

				<!--forth-->

				<div class="timeline__event animated fadeInUp timeline__event--type1">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						December 2016
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Run
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--first-->
				<div class="timeline__event  animated fadeInUp delay-3s timeline__event--type1">
					<div class="timeline__event__icon ">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						October 2017
					</div>
					<div class="timeline__event__content ">
						<div class="timeline__event__title">
							Super Mario Odyssey
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--second-->

				<div class="timeline__event animated fadeInUp delay-2s timeline__event--type2">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						June 2019
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Maker 2
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>

				<!--third-->

				<div class="timeline__event animated fadeInUp delay-1s timeline__event--type3">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						February 2021
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario 3D World + Bowser's Fury
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>

					</div>
				</div>
				<!--forth-->

				<div class="timeline__event animated fadeInUp timeline__event--type1">
					<div class="timeline__event__icon">
						<!-- <i class="lni-sport"></i>-->

					</div>
					<div class="timeline__event__date">
						December 2016
					</div>
					<div class="timeline__event__content">
						<div class="timeline__event__title">
							Super Mario Run
						</div>
						<div class="timeline__event__description">
							<p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Vel, nam! Nam eveniet ut aliquam ab asperiores, accusamus iure veniam corporis incidunt reprehenderit accusantium id aut architecto harum quidem dolorem in!</p>
						</div>
					</div>
				</div>--}}

	</div>
@endsection

{{--@section("style")--}}
{{--<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.7.2/animate.min.css'>--}}
<link rel="stylesheet" href="{{ asset("assets/css/timeline/style.css") }}">
<link rel="stylesheet" href="{{ asset("assets/css/timeline/animate.min.css") }}">
{{--@endsection--}}
