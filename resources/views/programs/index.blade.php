@extends('base', [
	'title' => 'Liste des programmes',
	'page_name' => 'Liste des programmes',
	'breadcrumbs' => [
		'Programmes',
		'Liste'
	]
])

@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route('programs.create') }}" class="btn btn-primary">
				Ajouter un programme
			</a>
		</div>
		<div class="card-body">
			<div class="dt-responsive">
				<table id="colum-render" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>Nom</th>
						<th>Date de début</th>
						<th>Date de fin</th>
						<th>Activités</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($programs as $key => $program)
						<tr>
							<td>{{ $program->name }}</td>
							<td>{{ $program->theme }}</td>
							<td>{{ $program->type->name }}</td>
							<td>{{ $program->created_at->translatedFormt('d F Y') }}</td>
							<td>2011/04/25</td>
							<td>$320,800</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>#</th>
						<th>Nom</th>
						<th>Date de début</th>
						<th>Date de fin</th>
						<th>Activités</th>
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