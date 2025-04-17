@php use App\Models\Department; @endphp
@extends('base', [
	'title' => __('Liste des départements'),
	'page_name' => __('Liste des départements'),
	'breadcrumbs' => [
		__('Départements'),
		__('Liste')
	]
])

@section('content')
	<div class="card">
		@can('create', Department::class)
			<div class="card-header text-end">
				<a href="{{ route('departments.create') }}" class="btn btn-primary">
					{{ __('Ajouter un département') }}
				</a>
			</div>
		@endcan
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Responsable') }}</th>
						<th>{{ __('Acronyme') }}</th>
						<th>{{ __('Nombre des membres du département') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($departments as $key => $department)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $department->name }}</td>
							<td class="text-wrap">{{ $department->leader?->getFullName() ?? __('Non assigné')}}</td>
							<td class="text-wrap">{{ $department->acronym ?? __('Non assigné') }}</td>
							<td>{{ $department->stars_count }} </td>
							<td class="text-center">
								<span id="btnGroupDrop1" type="button" class=""
											data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<i class="ph-duotone ph-dots-three-outline"></i>
								</span>
								<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
									<x-show-dropdown-item route="{{ route('departments.show', $department) }}"/>
									<x-edit-dropdown-item route="{{ route('departments.edit', $department) }}"/>
									<x-delete-dropdown-item
										onclick="showDeleteModal('{{ route('departments.destroy', $department) }}')"/>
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
						<th>{{ __('Acronyme') }}</th>
						<th>{{ __('Nombre des membres du département') }}</th>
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
