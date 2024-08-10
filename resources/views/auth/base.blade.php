<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>{{ $title ?? "Page title" }} | {{ env('APP_NAME') }} </title>
	<style>
		body {
			margin: 0;
			padding: 0;
			font-family: "Inter var", sans-serif;
			background: linear-gradient(to bottom, #6610f2 55%, #ffffff 45%);
			height: 100vh;
			display: flex;
			justify-content: center;
			align-items: center;
			position: relative;
		}

		.my-card {
			background-color: white;
			border-radius: 10px;
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
			padding: 20px;
			width: 400px;
		}

		.logo-image {
			width: 100px;
			margin-bottom: 20px;
		}

		.text-danger {
			color: #dc2626;
		}

		.language-select {
			position: absolute;
			top: 10px;
			right: 10px;
		}

		.language-select select {
			padding: 5px;
			border-radius: 5px;
			border: 1px solid #ccc;
		}
	</style>

	<link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon">
	<link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link"/>
	<link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link">
	<link rel="stylesheet" href="{{ asset('assets/css/style-preset.css') }}">
</head>
<body>

<div class="language-select">
	<form action="{{ route('set-locale') }}" method="POST">
		@csrf
		<select name="locale" onchange="this.form.submit()">
			<option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
			<option value="fr" {{ app()->getLocale() == 'fr' ? 'selected' : '' }}>Français</option>
		</select>
	</form>
</div>

@yield('content')

</body>

<script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
<script src="{{ asset('assets/js/plugins/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/pcoded.js') }}"></script>
<script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>

<script>preset_change("preset-2");</script>
</html>
