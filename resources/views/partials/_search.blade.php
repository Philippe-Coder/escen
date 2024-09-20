<div class="card">
	<div class="card-body p-3">
		<form action="{{ $searchRoute }}" method="POST">
			@csrf
			<div class="d-sm-flex align-items-center">
				<ul class="list-inline me-auto my-1">
					<li class="list-inline-item col-12 col-md-auto">
						<x-forms.label :content="__('Du')" for="start"/>
						<div class="form-search">
							<i class="ph-duotone ph-calendar"></i>
							<input type="datetime-local" class="form-control no-calendar-icon" id="start" name="start" value="{{old('start', $start ??'')}}"/>
						</div>
					</li>
					<li class="list-inline-item col-12 col-md-auto mt-3">
						<x-forms.label :content="__('Au')" for="end"/>
						<div class="form-search">
							<i class="ph-duotone ph-calendar"></i>
							<input type="datetime-local" class="form-control no-calendar-icon" id="end" name="end" value="{{old('end',$end ??'')}}"/>
						</div>
					</li>
					<li class="list-inline-item col-12 col-md-auto mt-3">
						<select class="form-select" name="direction">
							<option value="asc" @selected($direction ==="asc")>@lang('Ordre croissant')</option>
							<option value="desc" @selected($direction ==="desc")>@lang('Ordre décroissant')</option>
						</select>
					</li>
				</ul>
				<ul class="list-inline ms-auto my-1">

					<li class="list-inline-item align-bottom">
						  <a href="#" class="d-inline-flex d-xxl-none btn btn-link-primary align-items-center"
								data-bs-toggle="offcanvas" data-bs-target="#offcanvas_mail_filter">
								<i class="ti ti-filter f-16"></i> @lang('Filtrer')
						</a>
						<button href="#" class="d-none d-xxl-inline-flex btn btn-link-primary align-items-center"
						>
							<i class="ti ti-filter f-16"></i> @lang('Filtrer')
						</button>
					</li>
				</ul>
			</div>
		</form>
	</div>
</div>

<style>
/*	.no-calendar-icon::-webkit-calendar-picker-indicator {
		display: none;
	}

	!* Pour Firefox *!
	.no-calendar-icon {
		-moz-appearance: textfield;
		appearance: none;
	}*/
</style>
