@php use App\Enums\LocaleEnum;use Illuminate\Support\Str; @endphp
<div class="language-select">
	<form action="{{ route('set-locale') }}" method="POST">
		@csrf
		<select name="locale" onchange="this.form.submit()">
			@foreach(LocaleEnum::cases() as $case)
				<option
					value="{{ ($name = Str::lower($case->name)) }}" @selected(app()->getLocale() === $name)>{{ $case->value }}
				</option>
			@endforeach
		</select>
	</form>
</div>
