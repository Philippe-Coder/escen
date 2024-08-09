<script src="{{ asset('assets/js/plugins/notifier.js') }}"></script>

<script>

	@if(session()->has('error'))
	notify('Oups !', '{{ session()->pull('error') }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}')
	@endif

	@if(session()->has('warning'))
	notify('Attention !', '{{ session()->pull('warning') }}', 'warning', '{{ asset("assets/images/notification/warning.png") }}')
	@endif

	@if(session()->has('info'))
	notify('Tiens donc !', '{{ session()->pull('info') }}', 'info', '{{ asset("assets/images/notification/info.png") }}')
	@endif

	@if(session()->has('success'))
	notify('Super !', '{{ session()->pull('success') }}', 'success', '{{ asset("assets/images/notification/success.png") }}')
	@endif

	@foreach($errors->all() as $error)
	notify('Oups !', '{{ $message }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}', 0)
	@endforeach

	function notify(title, content, color = 'info', image = '{{ asset("assets/images/notification/info.png") }}', duration = 4000) {
		console.log('color: ', color)
		notifier.show(title, content, color, image, duration)
	}

</script>
