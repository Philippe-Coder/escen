@extends('base', [
	'title' => __("Liste des Familles d'Impact"),
	'page_name' => __("Liste des Familles d'Impact"),
	'breadcrumbs' => [
		__("Familles d'Impact"),
		__('Liste')
	]
])

@section('content')
	<div class="card">
		@can('create', Department::class)
			<div class="card-header text-end">
				<a href="{{ route('impact-families.create') }}" class="btn btn-primary">
					{{ __("Ajouter une Famille d'Impact") }}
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
						<th>{{ __('Code') }}</th>
						<th>{{ __('Responsable') }}</th>
						<th>{{ __("Hôte") }}</th>
						<th>{{ __("Nombre des membres de la Famille d'Impact") }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($impactFamilies as $key => $family)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $family->name }}</td>
							<td class="text-wrap">{{ $family->code ?? '--' }}</td>
							<td class="text-wrap">{{ $family->leader?->getFullName() ?? __('Non assigné')}}</td>
							<td class="text-wrap">{{ $family->host_name ?? __('Non assigné')}}</td>
							<td>{{ $family->getAllMembersCount() }} </td>
							<td class="text-center">
								<span id="btnGroupDrop1" type="button" class=""
											data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<i class="ph-duotone ph-dots-three-outline"></i>
								</span>
								<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
									<x-show-dropdown-item route="{{ route('impact-families.show', $family) }}"/>
									<x-edit-dropdown-item route="{{ route('impact-families.edit', $family) }}"/>
									<x-delete-dropdown-item
										onclick="showDeleteModal('{{ route('impact-families.destroy', $family) }}')"/>
								</div>
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Code') }}</th>
						<th>{{ __('Responsable') }}</th>
						<th>{{ __("Hôte") }}</th>
						<th>{{ __("Nombre des membres de la Famille d'Impact") }}</th>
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
