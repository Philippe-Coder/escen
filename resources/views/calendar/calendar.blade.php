@extends('base', [
	'breadcrumbs' =>  [__('Calendrier')],
	'page_name' => __('Calendrier'),
	'title' => __('Calendrier'),
])

@section('content')
	<div class="card">
		<form>
			<div class="card-body p-3">
				<div class="d-sm-flex align-items-center row">

					<div class="form-group col-12 col-md-6 mt-3">
						<x-forms.label for="activityables-select" :content="__('Salles')"/>
						<select class="form-select" name="direction" multiple data-trigger id="rooms-select">
							@foreach($rooms as $room)
								<option value="{{ $room->uuid }}">
									{{ $room->name }}
								</option>
							@endforeach
						</select>
					</div>

					<div class="form-group col-12 col-md-6 mt-3">
						<x-forms.label for="activityables-select" :content="__('Portées')"/>
						<select class="form-select" name="direction" multiple data-trigger id="scopes-select">
							@foreach($activityablesGroups as $activityablesGroup)
								@foreach($activityablesGroup as $activityable)
									<option value="{{ $activityable->id. '.' .$activityable->type }}">
										{{ $activityable->name }}
									</option>
								@endforeach
							@endforeach
						</select>
					</div>

					<div class="form-group col-12 col-md-6">
						<x-forms.label :content="__('Du')" for="start"/>
						<div class="input-group">
							<div class="input-group-text">
								<i class="ph-duotone ph-calendar-x" onclick="document.getElementById('start').value = null;"></i></div>
							<input type="date" class="form-control" id="start" name="start"
										 value="{{old('start', $start ??'')}}">
						</div>
					</div>

					<div class="form-group col-12 col-md-6">
						<x-forms.label :content="__('Au')" for="end"/>
						<div class="input-group">
							<div class="input-group-text">
								<i class="ph-duotone ph-calendar-x" onclick="document.getElementById('end').value = null;"></i></div>
							<input type="date" class="form-control" id="end" name="end"
										 value="{{old('end', $end ??'')}}">
						</div>
					</div>
				</div>
			</div>
			<div class="card-footer text-end">
				<button class="btn btn-secondary" type="reset">@lang('Réinitialiser')</button>
				<button type="button" class="btn btn-primary" onclick="getActivities();">@lang('Filtrer')</button>
			</div>
		</form>
	</div>

	<div class="card">
		<div class="card-body position-relative">
			<div id="calendar" class="calendar"></div>
		</div>
	</div>

	<div class="modal fade" id="calendar-modal" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h3 class="calendar-modal-title f-w-600 text-truncate">Modal title</h3>
					<a href="#" class="avtar avtar-s btn-link-danger btn-pc-default" data-bs-dismiss="modal">
						<i class="ti ti-x f-20"></i>
					</a>
				</div>
				<div class="modal-body">
					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-secondary">
								<i class="ti ti-heading f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>@lang('Nom')</b></h5>
							<p class="pc-event-title text-muted" id="name"></p>
						</div>
					</div>
					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-primary">
								<i class="ti ti-file-text f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>@lang('Description')</b></h5>
							<p class="pc-event-description text-muted" id="description"></p>
						</div>
					</div>
					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-warning">
								<i class="ti ti-map-pin f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>@lang('Lieu de tenue')</b></h5>
							<p class="pc-event-venue text-muted" id="location"></p>
						</div>
					</div>
					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-danger">
								<i class="ti ti-calendar-event f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>Date</b></h5>
							<p class="pc-event-date text-muted" id="date"></p>
						</div>
					</div>

					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-danger">
								<i class="ph-duotone ph-question f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>@lang('Type')</b></h5>
							<p class="pc-event-date text-muted" id="type">
								En ligne, En présentiel
							</p>
						</div>
					</div>

					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-danger">
								<i class="ph-duotone ph-youtube-logo f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>@lang('Lien Youtube')</b></h5>
							<p class="pc-event-date text-muted">
								<a href="#" id="youtube" target="_blank">
									@lang('Lien Youtube') <i class="ph-duotone ph-arrow-square-out f-18"></i>
								</a>
							</p>
						</div>
					</div>

					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-primary">
								<i class="ph-duotone ph-facebook-logo f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>@lang('Lien Facebook')</b></h5>
							<p class="pc-event-date text-muted">
								<a href="#" id="facebook" target="_blank">
									@lang('Lien Facebook') <i class="ph-duotone ph-arrow-square-out f-18"></i>
								</a>
							</p>
						</div>
					</div>

					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-warning">
								<i class="ph-duotone ph-instagram-logo f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>@lang('Lien Instagram')</b></h5>
							<p class="pc-event-date text-muted">
								<a href="#" id="instagram" target="_blank">
									@lang('Lien Instagram') <i class="ph-duotone ph-arrow-square-out f-18"></i>
								</a>
							</p>
						</div>
					</div>

				</div>
				<div class="modal-footer justify-content-between">
					<div class="flex-grow-1 text-end">
						<button type="button" class="btn btn-primary" data-bs-dismiss="modal">@lang('Fermer')</button>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection


@section('script')
	<script src="{{ asset('assets/js/plugins/index.global.min.js') }}"></script>
	<script src="{{ asset('assets/js/plugins/sweetalert2.all.min.js') }}"></script>
	@include('calendar._script')
@endsection
