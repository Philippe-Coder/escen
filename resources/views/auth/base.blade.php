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

	@include('auth._style')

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
	<!-- Favicon -->
	<link rel="shortcut icon" href="{{ asset('assets/images/logo-icc.png') }}" type="image/x-icon">
</head>
<body>

@include('auth._locale-select')

<!-- Page-wrapper-Start -->
<div class="page_wrapper">

	@include("partials._loader")


	{{--	@include('auth._locale-select')--}}
	<div class="full_bg">

		<div class="container">
			<section class="signup_section">

				<div class="top_part">
					<a class="navbar-brand" href="#">
						<img src="{{ asset('assets/images/logo-icc.png') }}" alt="logo">
					</a>
				</div>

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
