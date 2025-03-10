@extends('base', [
	'title' => __('Liste des propositions de trajets'),
	'page_name' => __('Liste des propositions de trajets'),
	'breadcrumbs' => [
		__('Trajets'),
		__('Liste')
	]
])

@section('content')
	@include('partials._search', ['searchRoute' => route('trips.search'), 'start' => $start, 'end' => $end])
	@if($trajets->isEmpty())
		<x-empty-list/>
	@else
		<div class="card">
			<div class="card-header text-end row">
				<div class="my-auto col-2">
					<ul class="nav nav-pills nav-files" id="pills-tab" role="tablist">
						<li class="nav-item" role="presentation">
							<button type="button" class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
											data-bs-target="#pills-home"
											role="tab" aria-controls="pills-home" aria-selected="true">
								<i class="ti ti-layout-grid"></i>
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button type="button" class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
											data-bs-target="#pills-profile"
											role="tab" aria-controls="pills-profile" aria-selected="false" tabindex="-1">
								<i class="ti ti-layout-list"></i>
							</button>
						</li>
					</ul>
				</div>
				<input type="search" class="form-control col-3">
			</div>
			<div class="card-body">
				<div class="tab-content" id="pills-tabContent">
					@include('trips._mosaic')
					@include('trips._list')
				</div>
			</div>
		</div>
		<div class="d-flex justify-content-center mt-4">
			{{ $trajets->links() }}
		</div>
	@endif
@endsection

@section('script')
	@include('partials._dt-scripts')
	<script>
		new DataTable('#myTable', {
			layout: {
				bottomStart: {
					paging: {
						type: 'simple'
					}
				}
			},
		});
	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
