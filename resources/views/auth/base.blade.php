<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $title ?? "Page title" }} | {{ env('APP_NAME') }} </title>
	@include('auth._style')

	<link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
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
