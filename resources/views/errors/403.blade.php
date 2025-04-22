<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>

	<title>403 | @lang('Accès non autorisé')</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
	<meta name="keywords" content="ICC, ICC-LOMÉ, ICC COVOITURAGE, ICC-TOGO">
	<meta name="author" content="neostart">

	<!-- [Favicon] icon -->
	<link rel="icon" href="{{ asset('assets/images/logo-icc.png') }}" type="image/x-icon"> <!-- [Font] Family -->
	<link rel="stylesheet" href="{{asset('assets/fonts/inter/inter.css') }}" id="main-font-link">
	<!-- [Template CSS Files] -->
	<link rel="stylesheet" href="{{asset ('assets/css/style.css')}}" id="main-style-link">
	<link rel="stylesheet" href="{{asset('assets/css/style-preset.css') }}">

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


</head>
<!-- [Head] end -->
<!-- [Body] Start -->

<body data-pc-preset="preset-2" data-pc-sidebar-caption="true" data-pc-direction="ltr" data-pc-theme_contrast=""
			data-pc-theme="light">

<!-- [ Main Content ] start -->
<div class="maintenance-block">
	<div class="container">
		<div class="row">
			<!-- [ sample-page ] start -->
			<div class="col-sm-12">
				<div class="card construction-card">
					<div class="card-body">
						<div class="construction-image-block">
							<div class="row justify-content-center">
								<div class="col-10">
									<img class="img-fluid" src="{{ asset("assets/images/pages/img-cunstruct-2.svg") }}" alt="img">
								</div>
							</div>
						</div>
						<div class="text-center">
							<h1 class="mt-4"><b>403 : @lang("Accès non autorisé")</b></h1>
							<p class="mt-4 text-muted">{!! $exception->getMessage() !!}</p>
							<a type="button" href="" class="btn btn-primary mb-3">@lang("Me reconnecter")</a>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- [ sample-page ] end -->
	</div>
</div>

<script src="{{ asset("assets/js/plugins/bootstrap.min.js") }}"></script>
<script src="{{ asset("assets/js/fonts/custom-font.js") }}"></script>

</body>
</html>

