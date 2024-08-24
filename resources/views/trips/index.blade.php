@extends('base', [
	'title' => __('Liste des trajets'),
	'page_name' => __('Liste des trajets'),
	'breadcrumbs' => [
		__('Trajets'),
		__('Liste')
	]
])

@section('content')
	@if($trajets->isEmpty())
		<x-empty-list/>
	@else
		<div class="card">
			<div class="card-body">
				<div class="dt-responsive">
					<table id="myTable" class="table table-striped table-bordered nowrap">
						<thead>
						<tr>
							<th>#</th>
							<th>{{ __('Activité') }}</th>
							<th>{{ __('Initiateur de trajet') }}</th>
							<th>{{ __('Chiffres') }}</th>
							<th></th>
						</tr>
						</thead>
						<tbody>
						@foreach($trajets as $key => $trajet)
							<tr>
								<td class="text-wrap">{{ ++$key }}</td>
								<td class="text-wrap">
									<b>{{__("Nom")}}</b>: {{ $trajet->activity->name }} <br>
									<b>{{__("Date")}}</b>: {{ formatDateBasedOnLocale($trajet->activity->date) }}
								</td>
								<td class="text-wrap">
									<b>{{__("Initiateur")}}</b>: {{ $trajet->initiator->getFullName() }} <br>
									<b>{{__("Véhicule")}}</b>:
									{{ $trajet->vehicle->type->translated() }}, {{ $trajet->vehicle->brand }}, {{ $trajet->vehicle->model}}
									<br>
								</td>
								<td>
									{{ $trajet->places }} {{ __('Places')}} <br>
									{{ $trajet->reservations_count }} {{ __('Demandes')}}
								</td>
								<td class="text-center">
									<a href="{{ route('trips.show', $trajet) }}" class="btn btn-primary">
										{{__("Détails")}}
									</a>
								</td>
							</tr>
						@endforeach
						</tbody>
						<tfoot>
						{{--<tr>
							<th>#</th>
							<th>{{ __('Activité') }}</th>
							<th>{{ __('Initiateur de trajet') }}</th>
							<th>{{ __('Chiffres') }}</th>
							<th></th>
						</tr>--}}
						</tfoot>
					</table>
				</div>
			</div>
		</div>
		<div class="d-flex justify-content-center mt-4">
{{--			{{ $trajets->links() }}--}}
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
			serverSide: true,
			{{--ajax: '{{ route('paginator.test') }}'--}}
			ajax: function () {
				$.get('{{ route('paginator.test') }}').then(function (data) {
					console.log('data: ', data);
					console.log('this: ', this);
				})
			}
		});
	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
