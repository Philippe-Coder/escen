@extends('base', [
	'title' => __('Liste des églises'),
	'page_name' => __('Liste des églises'),
	'breadcrumbs' => [
		__('Églises'),
		__('Liste')
	]
])

@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route('churches.create') }}" class="btn btn-primary">
				{{ __('Ajouter une église') }}
			</a>
		</div>
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Responsable') }}</th>
						<th>{{ __('Activités') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($churches as $key => $church)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $church->name }}</td>
							<td class="text-wrap">{{ $church->responsable->lastname . ' ' . $church->responsable->firstname }}</td>
							<td>0 Activités</td>
							<td class="text-center">
								<span id="btnGroupDrop1" type="button" class=""
											data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<i class="fas fa-ellipsis-h pointer-event"></i>
								</span>
								<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
									<x-show-dropdown-item route="{{ route('churches.show', $church) }}"/>
									<x-edit-dropdown-item route="{{ route('churches.edit', $church) }}"/>
									<x-delete-dropdown-item
										onclick="showDeleteModal('{{ route('churches.destroy', $church) }}')"/>
									<x-dropdown-item content="Ajouter un programme" icon="ph-duotone ph-list-plus"
																	 route="{{ route('programs.create', ['church' => $church]) }}"/>
								</div>
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Responsable') }}</th>
						<th>{{ __('Activités') }}</th>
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
	<script>
		notify('test', 'test')
	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection