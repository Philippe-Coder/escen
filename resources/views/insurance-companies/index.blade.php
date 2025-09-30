@extends('base', [
    'title' => __("Compagnies d'assurance"),
    'page_name' => __("Compagnies d'assurance"),
    'breadcrumbs' => [__("Compagnies d'assurance")],
])

@section("content")
	<div class="col-sm-12">
		<div class="d-flex justify-content-between align-items-center mb-3">
			<h2>@lang("Compagnies d'assurance")</h2>
			<a href="{{ route('insurance-companies.create') }}" class="btn btn-success">
				<i class="ph-duotone ph-plus"></i> @lang('Ajouter une assurance')
			</a>
		</div>
		<div class="card">
			<div class="card-body">
				<div class="dt-responsive table-responsive">
					<table id="full-row-reorder" class="table table-striped table-bordered nowrap">
						<thead>
						<tr>
							<th>@lang("N°")</th>
							<th>@lang("Nom")</th>
							<th>@lang("Nombre d'assurés")</th>
							<th></th>
						</tr>
						</thead>
						<tbody>
						@foreach($companies as $key => $company)
							<tr>
								<td>{{ ++$key }}</td>
								<td>{{ $company->name }}</td>
								<td>
									{{ $company->vehicles_count }}
								</td>
								<td class="text-center">
									<span id="btnGroupDrop1" type="button" class=""
										data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="ph-duotone ph-dots-three-outline"></i>
										</span>
									<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
										<x-show-dropdown-item route="{{ route('insurance-companies.show', $company) }}"/>
										@can('admin')
											<a href="{{ route('insurance-companies.edit', $company) }}" class="dropdown-item">
												<i class="ph-duotone ph-pencil"></i> @lang('Modifier')
											</a>
											<form action="{{ route('insurance-companies.destroy', $company) }}" method="POST" onsubmit="return confirm('@lang('Confirmer la suppression ?')');">
												@csrf
												@method('DELETE')
												<button type="submit" class="dropdown-item text-danger">
													<i class="ph-duotone ph-trash"></i> @lang('Supprimer')
												</button>
											</form>
										@endcan
									</div>
								</td>
							</tr>
						@endforeach
						</tbody>
						<tfoot>
						<tr>
							<th>@lang("N°")</th>
							<th>@lang("Nom")</th>
							<th>@lang("Nombre d'assurés")</th>
							<th></th>
						</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
@endsection
