<div class="star">
	@if($hasClasses)
		@foreach($classes as $class)
			<i class="fas fa-star {{ $class }}"></i>
		@endforeach
		@if($showCount)
			<span class="text-sm text-muted">({{$count}})</span>
		@endif
	@else
		-
	@endif
</div>
