@php use App\Enums\LocaleEnum; @endphp
<li class="pc-h-item">
	<a href="#" class="pc-head-link me-0"
		 data-bs-toggle="dropdown"
		 role="button"
		 aria-haspopup="false"
		 aria-expanded="false">
		<i class="ph-duotone ph-translate"></i>
	</a>
	<div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
		@foreach(LocaleEnum::cases() as $locale)
			<a href="#" class="dropdown-item align-content-around" data-locale="{{ $locale->camelLowerName() }}" onclick="changeLocale(this)">
				<img src="{{$locale->flag()}}" alt="{{$locale->value}}-flag" style="width: 20px;  height: 20px" class="mx-2">
				<span>{{ $locale->value }}</span>
				@if(app()->getLocale() === $locale->camelLowerName())
					<i class="ti ti-check"></i>
				@endif
			</a>
		@endforeach
	</div>
</li>

<form action="{{ route('set-locale') }}" method="post" id="locale-form" hidden="">
	@csrf
	<input type="hidden" name="locale" id="locale-hidden-input">
</form>
