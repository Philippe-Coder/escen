<script src="{{ asset('assets/js/plugins/notifier.js') }}"></script>

<script>

	@if(session()->has('error'))
	notify('{{ __('Oups!') }}', '{{ session()->pull('error') }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}')
	@endif

	@if(session()->has('warning'))
	notify('{{ __('Attention!') }}', '{{ session()->pull('warning') }}', 'warning', '{{ asset("assets/images/notification/warning.png") }}')
	@endif

	@if(session()->has('info'))
	notify('{{ __('Tiens donc!') }}', '{{ session()->pull('info') }}', 'info', '{{ asset("assets/images/notification/info.png") }}')
	@endif

	@if(session()->has('success'))
	notify('{{ __('Super!') }}', '{{ session()->pull('success') }}', 'success', '{{ asset("assets/images/notification/success.png") }}')
	@endif

	@foreach($errors->all() as $error)
	notify('{{ __('Oups!') }}', '{{ $error }}', 'danger', '{{ asset("assets/images/notification/danger.png") }}', 0)
	@endforeach

	function notify(title, content, color = 'info', image = '{{ asset("assets/images/notification/info.png") }}', duration = 4000) {
		notifier.show(title, content, color, image, duration)
	}

</script>

<script>
	const title = '{{__("Super")}}';

	function readAll() {
		$.get('{{ route('notifications.read-all') }}').then((response) => {
			notify(title, response.message, 'success', '{{ asset("assets/images/notification/success.png") }}');
		})
	}

	function deleteAll() {
		$.get('{{ route('notifications.delete-all') }}').then((response) => {
			notify(title, response.message, 'success', '{{ asset("assets/images/notification/success.png") }}');
		})
	}
</script>
