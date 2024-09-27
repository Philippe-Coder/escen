@extends('base', [
	'breadcrumbs' =>  ['Calendrier']
])

@section('content')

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
							<p class="pc-event-title text-muted"></p>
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
							<p class="pc-event-description text-muted"></p>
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
							<p class="pc-event-venue text-muted"></p>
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
							<p class="pc-event-date text-muted"></p>
						</div>
					</div>

					<div class="d-flex">
						<div class="flex-shrink-0">
							<div class="avtar avtar-xs bg-light-danger">
								<i class="ti ti-calendar-event f-20"></i>
							</div>
						</div>
						<div class="flex-grow-1 ms-3">
							<h5 class="mb-1"><b>@lang('Type')</b></h5>
							<p class="pc-event-date text-muted">
								En ligne, En présentiel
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
