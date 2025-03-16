@extends('base', [
    'title' => __('Messages de contact'),
    'page_name' => __('Messages de contact'),
    'breadcrumbs' => [__('Messages de contact')],
])

@section("content")
	<div class="col-sm-12">
		<div class="card">
			<div class="card-body">
				<div class="dt-responsive table-responsive">
					<table id="full-row-reorder" class="table table-striped table-bordered nowrap">
						<thead>
						<tr>
							<th>#</th>
							<th>@lang("Auteur")</th>
							<th>@lang("Titre")</th>
							<th>@lang("Date de soumission")</th>
							<th>@lang("Statut")</th>
							<th></th>
						</tr>
						</thead>
						<tbody>
						@foreach($messages as $key => $message)
							<tr>
								<td>{{++$key}} </td>
								<td>{{$message->name}}</td>
								<td>
									{{$message->subject}}
								</td>
								<td>
									{{ formatDatetimeBasedOnLocale($message->created_at) }}
								</td>
								<td>
									@lang("Traité par"): {{$message->admin?->getFullName() ?? "--"}} <br>
									@lang("Date")
									: {{ $message->updated_at ? formatDatetimeBasedOnLocale($message->updated_at) : "--" }}
								</td>
								<td class="text-center">
									<span id="btnGroupDrop1" type="button" class=""
												data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
										<i class="ph-duotone ph-dots-three-outline"></i>
									</span>
									<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
										<x-show-dropdown-item route="{{ route('messages.show', $message) }}"/>
									</div>
								</td>
							</tr>
						@endforeach
						</tbody>
						<tfoot>
						<tr>
							<th>#</th>
							<th>@lang("Auteur")</th>
							<th>@lang("Titre")</th>
							<th>@lang("Date de soumission")</th>
							<th>@lang("Statut")</th>
							<th></th>
						</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
@endsection

@section('script')
	@include('partials._dt-scripts')
	<script src="{{asset('assets/js/plugins/dataTables.rowReorder.min.js')}}"></script>

	<script>
		let myTable = $('#full-row-reorder').DataTable({
			rowReorder: {
				selector: 'td:not(:nth-last-child(-n+2))'
			},
			pageLength: 50
		})

	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/rowReorder.bootstrap5.min.css') }}">
@endsection
