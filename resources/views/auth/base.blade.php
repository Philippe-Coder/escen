<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $title ?? "Page title" }} | {{ env('APP_NAME') }} </title>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="description" content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
	<meta name="keywords" content="ICC, ICC-LOMÉ, ICC COVOITURAGE, ICC-TOGO">
	<meta name="author" content="neostart">

	<!-- [Favicon] icon -->
	<link rel="icon" href="{{ asset('assets/images/logo-icc.png') }}" type="image/x-icon">
	<meta property="og:title" content="DASHBOARD | ICC-COVOITURAGE">
	<meta property="og:description" content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
	<meta property="og:image" content="{{ asset('assets/images/logo-icc.png') }}">
	<meta property="og:url" content="{{ url('/') }}">
	<meta property="og:type" content="website">

	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="DASHBOARD | ICC-COVOITURAGE">
	<meta name="twitter:description" content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
	<meta name="twitter:image" content="{{ asset('assets/images/logo-icc.png') }}">

	@include('auth._style')

	<link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link"/>
	<link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
	<link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">
</head>
<body>

@include('auth._locale-select')

@yield('content')

</body>

<script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/pcoded.js') }}"></script>
<script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>

<script>preset_change("preset-2");</script>
</html>
