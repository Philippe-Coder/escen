@php use App\Enums\LocaleEnum; @endphp
	<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{$title ?? ""}} | {{ config("app.name") }}</title>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
	<meta name="keywords" content="ICC, ICC-LOMÉ, ICC COVOITURAGE, ICC-TOGO">
	<meta name="author" content="neostart">

	<!-- [Favicon] icon -->
	<link rel="icon" href="{{ asset('assets/images/logo-icc.png') }}" type="image/x-icon">
	<meta property="og:title" content="DASHBOARD | ICC-COVOITURAGE">
	<meta property="og:description"
				content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
	<meta property="og:image" content="{{ asset('assets/images/logo-icc.png') }}">
	<meta property="og:url" content="{{ url('/') }}">
	<meta property="og:type" content="website">

	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="DASHBOARD | ICC-COVOITURAGE">
	<meta name="twitter:description"
				content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
	<meta name="twitter:image" content="{{ asset('assets/images/logo-icc.png') }}">

	<!-- icofont-css-link -->
	<link rel="stylesheet" href="{{ asset("assets/auth/css/icofont.min.css") }}">
	<!-- Bootstrap-Style-link -->
	<link rel="stylesheet" href="{{ asset("assets/auth/css/bootstrap.min.css") }}">
	<!-- Aos-Style-link -->
	<link rel="stylesheet" href="{{ asset("assets/auth/css/aos.css") }}">
	<!-- Coustome-Style-link -->
	<link rel="stylesheet" href="{{ asset("assets/auth/css/style.css") }}">
	<!-- Responsive-Style-link -->
	<link rel="stylesheet" href="{{ asset("assets/auth/css/responsive.css") }}">
	<link rel="stylesheet" href="{{ asset("assets/auth/css/responsive.css") }}">
	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('assets/images/logo-icc.png') }}" type="image/x-icon">
</head>
<body>

<!-- Page-wrapper-Start -->
<div class="page_wrapper">

	@include("partials._loader")

	<div class="full_bg">
		<div class="dropdown-container" style="position: fixed; top: 20px; right: 20px; z-index: 1000;">
			<div class="dropdown">
        <span class="dropdown-toggle"
							style="cursor: pointer; padding: 10px; background: #6a49f2; color: white; border-radius: 5px; display: inline-flex; align-items: center;"
							onclick="toggleDropdown()">
            <img src="{{ app()->getLocale() === 'fr' ? LocaleEnum::FR->flag() : LocaleEnum::EN->flag() }}"
								 alt="Selected language flag"
								 style="width: 20px; height: 20px; margin-right: 8px;">
            <span>{{ app()->getLocale() === 'fr' ? 'Français' : 'English' }}</span>
        </span>
				<div class="dropdown-menu" id="dropdownMenu"
						 style="display: none; position: absolute; right: 0; margin-top: 5px; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); overflow: hidden; width: 100%;">
					<ul style="list-style: none; padding: 0; margin: 0;">
						@foreach(LocaleEnum::cases() as $locale)
							<li>
								<a href="#" class="dropdown-item" data-locale="{{ $locale->camelLowerName() }}"
									 onclick="changeLocale(this)"
									 style="display: flex; align-items: center; padding: 10px 15px; text-decoration: none; color: #333; background: white; @if(app()->getLocale() === $locale->camelLowerName()) background: #d1e3ff; @endif">
									<img src="{{ $locale->flag() }}" alt="{{$locale->value}}-flag"
											 style="width: 20px; height: 20px; margin-right: 8px;">
									<span>{{ $locale->value }}</span>
								</a>
							</li>
						@endforeach
					</ul>
				</div>
			</div>
		</div>

		@include("auth._script")

		<div class="container">
			<section class="signup_section">

				<div class="top_part">
					<a class="navbar-brand" href="#">
						<img src="{{ asset('assets/images/logo-icc.png') }}" alt="logo">
					</a>
				</div>
				@include('auth._locale-select')

				<div class="signup_form">
					@yield("title_content")

					@yield("content")

					<p class="or_block">
						<span>@lang("OU")</span>
					</p>
					<div class="or_option">
						<p><a href="{{$secondLinkUrl ?? "#"}}">{{ $secondLinkText ?? "Second link" }}</a></p>
					</div>
				</div>
			</section>
		</div>

	</div>


</div>
<!-- Page-wrapper-End -->

</body>

<!-- Jquery-js-Link -->
<script src="{{ asset("assets/auth/js/jquery.js") }}"></script>
<!-- bootstrap-js-Link -->
<script src="{{ asset("assets/auth/js/bootstrap.min.js") }}"></script>
<!-- aos-js-Link -->
<script src="{{ asset("assets/auth/js/aos.js") }}"></script>
<!-- main-js-Link -->
<script src="{{ asset("assets/auth/js/main.js") }}"></script>
</html>
