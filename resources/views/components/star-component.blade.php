<div class="star f-18 mb-3">
	@if($hasClasses)
		@foreach($classes as $class)
			<i class="fas fa-star {{ $class }}"></i>
		@endforeach
		<span class="text-sm text-muted">({{$count}})</span>
	@else
		-
	@endif
</div>
