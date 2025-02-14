@php use App\Enums\TypeRoleEnum;use App\Models\Admin; @endphp
@extends('base', [
	'title' => __('Liste des Stars'),
	'page_name' => __('Liste des Stars'),
	'breadcrumbs' => [
		__('Stars'),
		__('Liste')
	]
])

@section('content')
	<div class="card">
		@can('create', Admin::class)
			<div class="card-header text-end">
				<a href="{{ route('stars.create') }}" class="btn btn-primary">
					{{ __('Ajouter une STAR(e)') }}
				</a>
			</div>
		@endcan
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Nom & prénom') }}</th>
						<th>{{ __('Appartenances') }}</th>
						<th>{{ __('Nombre de confirmations') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($stars as $key => $star)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $star->getFullName() }}</td>
							<td class="text-wrap">
								@if(auth()->user()->role->isAbove(TypeRoleEnum::ADMIN))
									<b>{{__("Nom")}}</b>:  {{ $star->department?->name ?? __('Non assigné') }} <br>
									<b>{{__("Église")}}</b>:  {{ $star->church?->name ?? __('Non assigné') }} <br>
									<b>{{__("Rôle")}}</b>:  {{ $star->role->translated() }}
								@else
									<b>{{__("Département")}}</b>:  {{ $star->department?->name ?? __('Non assigné') }} <br>
									<b>{{__("Famille d'Impact")}}</b>:  {{ $star->impactFamily?->name ?? __('Non assigné') }}
								@endif
							</td>
							<td>{{$star->validated_count. ' ' . __(($star->validated_count <= 1 ? __('Confirmation') : __('Confirmations')))}}</td>
							<td class="text-center">
								<span id="btnGroupDrop1" type="button" class=""
											data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<i class="ph-duotone ph-dots-three-outline"></i>
								</span>
								<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
									<x-show-dropdown-item route="{{ route('stars.show', $star) }}"/>
									@can('create', Admin::class)
										<x-edit-dropdown-item route="{{ route('stars.edit', $star) }}"/>
										<x-delete-dropdown-item
											onclick="showDeleteModal('{{ route('stars.destroy', $star) }}')"/>
									@endcan
								</div>
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>{{ __('#') }}</th>
						<th>{{ __('Nom & prénom') }}</th>
						<th>{{ __('Appartenances') }}</th>
						<th>{{ __('Nombre de confirmations') }}</th>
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
