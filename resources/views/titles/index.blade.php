@extends('base', [
	'title' => __("Liste des titres"),
	'breadcrumbs' => [
		__("Titres"),
		__("Liste")
	],
	'page_name' => __("Liste des titres")
])

@section('content')
	<div class="card">
		<div class="card-header text-end">
			<button data-pc-animate="blur" type="button" class="btn btn-primary" data-bs-toggle="modal"
							data-bs-target="#animateModal">
				@lang('Ajouter un titre')
			</button>
		</div>
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Nombre de détenteurs') }}</th>
						<th>{{ __('Date de création') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($titles as $key => $title)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $title->name }}</td>
							<td>{{$title->holders_count. ' ' . __(($title->validated_count <= 1 ? __('Détenteur') : __('Détenteurs')))}}</td>
							<td class="text-wrap">{{ formatDateBasedOnLocale($title->created_at) }}</td>
							<td class="text-center">
								<span id="btnGroupDrop1" type="button" class=""
											data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<i class="ph-duotone ph-dots-three-outline"></i>
								</span>
								<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
									<x-show-dropdown-item route="{{ route('stars.show', $title) }}"/>
									<x-edit-dropdown-item route="{{ route('stars.edit', $title) }}"/>
									<x-delete-dropdown-item
										onclick="showDeleteModal('{{ route('stars.destroy', $title) }}')"/>
								</div>
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>{{ __('#') }}</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Nombre de détenteurs') }}</th>
						<th>{{ __('Date de création') }}</th>
						<th></th>
					</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
	@include('titles._form')
@endsection

@section('script')
	@include('partials._dt-scripts')
	<script>

		const holdersRequestUrl = '{{""}}';
		animatePcModal('animateModal')

		$('animateModal').on('show.bs.modal', function () {
			$.get(holdersRequestUrl)
				.then(response => {
					console.log("response: ", response)
				})
				.catch(error => {
					console.log('error: ', error)
				});
		})
	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
