<script src="{{ asset('assets/js/plugins/notifier.js') }}"></script>

<script>

	@if(session()->has('error'))
	notify('Oups !', '{{ session()->pull('error') }}', '{{ asset("assets/images/notification/danger.png") }}', 'danger')
	@endif

	@if(session()->has('warning'))
	notify('Attention !', '{{ session()->pull('warning') }}', '{{ asset("assets/images/notification/warning.png") }}', 'warning')
	@endif

	@if(session()->has('info'))
	notify('Tiens donc !', '{{ session()->pull('info') }}', '{{ asset("assets/images/notification/info.png") }}', 'info')
	@endif

	@if(session()->has('success'))
	notify('Tiens donc !', '{{ session()->pull('info') }}', '{{ asset("assets/images/notification/success.png") }}', 'info')
	@endif

	@foreach($errors->all() as $error)
	notify('Oups !', '{{ $error }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}', 0)
	@endforeach

	function notify(title, content, color = 'info', image = '{{ asset("assets/images/notification/info.png") }}', duration = 4000) {
		notifier.show(title, content, color, image, duration)
	}

</script>
