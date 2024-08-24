@extends('base', [
    'title' => __('Demandes à corriger'),
    'page_name' => __('Demandes à corriger'),
    'breadcrumbs' => [__('Demandes à corriger'), __('Liste')],
])

@section('content')
{{-- Debug: dd() pour afficher les données --}}
@dd($vehicles)
	<div class="card">
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Identité') }}</th>
						<th>{{ __('Informations') }}</th>
						<th>{{ __('Motifs') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($vehicles as $key => $vehicle)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">
								<b>{{__('Nom du conducteur')}}</b>: {{ $vehicle->user->getFullName() }} <br>
								
							</td>
							<td class="text-wrap">
								<b>{{ __('Date de soumission') }}</b>: {{ $vehicle->created_at->translatedFormat('d-m-Y H:i') }} <br>
								<b>{{__('Marque')}}</b>: {{ $vehicle->brand }} <br>
								<b>{{__('Immatriculation')}}</b>: {{ $vehicle->immatriculation }} <br>

							</td>
							<td class="text-wrap">{{$vehicle->user->motif }}</td>
							<td class="text-center">
								<a href="{{ route('vehicles.show-verification', $vehicle) }}" class="btn btn-primary">
									{{ __('Détails') }}
								</a>
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>#</th>
						<th>{{ __('Identité') }}</th>
						<th>{{ __('Informations') }}</th>
						<th>{{ __('Motifs') }}</th>
						<th></th>
					</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
@endsection

@section('script')
	@include('partials._dt-scripts')
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection