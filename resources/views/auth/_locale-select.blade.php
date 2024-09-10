@php use App\Enums\LocaleEnum;@endphp
<div class="language-select">
	<a href="#" class="pc-head-link me-0"
		 data-bs-toggle="dropdown"
		 role="button"
		 aria-haspopup="false"
		 aria-expanded="false">
		<i class="ph-duotone ph-translate" style="color: white;
  font-size: 1.5rem;"></i>
	</a>
	<div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
		@foreach(LocaleEnum::cases() as $locale)
			<a href="#" class="dropdown-item align-content-around" data-locale="{{ $locale->camelLowerName() }}"
				 onclick="changeLocale(this)"
				 style="@if(app()->getLocale() === $locale->camelLowerName()) background: #d1e3ff @endif">
				<img src="{{$locale->flag()}}" alt="{{$locale->value}}-flag" style="width: 20px;  height: 20px" class="mx-2"> &nbsp;
				<span>{{ $locale->value }}</span>
			</a>
		@endforeach
	</div>
</div>

<script>
	function changeLocale(target) {
		let localeInput = document.getElementById('locale-hidden-input');
		localeInput.value = target.getAttribute('data-locale');
		localeInput.form.submit();
		// console.log('form: ', localeInput.form)
	}
</script>

<form action="{{ route('set-locale') }}" method="post" id="locale-form" hidden="">
	@csrf
	<input type="hidden" name="locale" id="locale-hidden-input">
</form>
