<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{$title ?? ""}} | {{ config("app.name") }}</title>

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

<!-- Page-wrapper-Start -->
<div class="page_wrapper">
	<!-- Preloader -->
	<div id="preloader">
		<div id="loader"></div>
	</div>

	@include('auth._locale-select')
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

<!-- Jquery-js-Link -->
<script src="{{ asset("assets/auth/js/jquery.js") }}"></script>
<!-- bootstrap-js-Link -->
<script src="{{ asset("assets/auth/js/bootstrap.min.js") }}"></script>
<!-- aos-js-Link -->
<script src="{{ asset("assets/auth/js/aos.js") }}"></script>
<!-- main-js-Link -->
<script src="{{ asset("assets/auth/js/main.js") }}"></script>

</body>

</html>
