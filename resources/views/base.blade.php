@php use Illuminate\Support\Facades\Auth; @endphp
	<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

@php($authenticatedUser = Auth::user())
@php($userFormatedNotifications = getUserFormatedNotifications())

<head>
	<title> {{ $title ?? 'Title' }} |{{ env('APP_NAME') }}</title>
	@include('partials._head')
</head>

<body data-pc-preset="preset-1" data-pc-sidebar-caption="true" data-pc-direction="ltr"
			data-pc-theme="light">

@include('partials._loader')

@include('partials._side-bar')

@include('partials._header')

@include('partials._announcements')

<div class="pc-container">
	<div class="pc-content">

		@include('partials._bread-crumbs')

		<div class="row">
			<div class="col-sm-12">
				@yield('content')
			</div>
		</div>

	</div>
</div>

@include('partials._footer')


@include('partials._deleteScript')
@include('partials._notifications')

@include('partials._scripts')
@include('partials._logout-form')
@include('partials._locale-form')
{{--@include('partials._off-canvas')--}}
</body>

</html>
