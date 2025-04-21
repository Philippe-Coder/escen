<!-- [Meta] -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
<meta name="keywords" content="ICC, ICC-LOMÉ, ICC COVOITURAGE, ICC-TOGO">
<meta name="author" content="neostart">

<!-- [Favicon] icon -->
<link rel="icon" href="{{ asset('assets/images/logo-icc.png') }}" type="image/x-icon"> <!-- [Font] Family -->
<link rel="stylesheet" href="{{asset('assets/fonts/inter/inter.css') }}" id="main-font-link">
<!-- [Tabler Icons] https://tablericons.com -->
<link rel="stylesheet" href="{{asset ('assets/fonts/tabler-icons.min.css')}}">
<!-- [Feather Icons] https://feathericons.com -->
<link rel="stylesheet" href=" {{asset ('assets/fonts/feather.css')}}">
<!-- [Font Awesome Icons] https://fontawesome.com/icons -->
<link rel="stylesheet" href="{{asset ('assets/fonts/fontawesome.css')}}">
<!-- [Material Icons] https://fonts.google.com/icons -->
<link rel="stylesheet" href="{{asset ('assets/fonts/material.css')}}">
<!-- [Template CSS Files] -->
<link rel="stylesheet" href="{{asset ('assets/css/style.css')}}" id="main-style-link">
<link rel="stylesheet" href="{{asset('assets/css/style-preset.css') }}">
<link rel="stylesheet" href="{{asset('assets/css/plugins/notifier.css') }}">

<meta property="og:title" content="DASHBOARD | ICC-COVOITURAGE">
<meta property="og:description" content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
<meta property="og:image" content="{{ asset('assets/images/logo-icc.png') }}">
<meta property="og:url" content="{{ url('/') }}">
<meta property="og:type" content="website">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="DASHBOARD | ICC-COVOITURAGE">
<meta name="twitter:description" content="Application administrative de l'application de covoiturage de l'Église ICC au Togo">
<meta name="twitter:image" content="{{ asset('assets/images/logo-icc.png') }}">

<style>
	.notifier-container {
		z-index: 1051;
	}
	.ph-duotone.ph-dots-three-outline {
		font-size: 2em;
		border: 5px;
	}
</style>

@yield('style')
