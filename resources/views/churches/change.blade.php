@extends('base', [
	'title' => __("Changer d'église"),
	'page_name' => __("Changer d'église"),
	'breadcrumbs' => [
		__('Églises'),
		__("Changer d'église")
	]
])

@section('content')
	<div class="card">
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Responsable') }}</th>
						<th>@lang("Actions")</th>
					</tr>
					</thead>
					<tbody>
					@php($user = auth()->user())
					@foreach($churches as $key => $church)
						<tr @if($church->id === $user->current_church) class="table-success" @endif>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $church->name }}</td>
							<td class="text-wrap">{{ $church->responsable?->getFullName() ?? "--" }}</td>
							<td class="text-center">
								@if($church->id !== $user->current_church)
									<a href="{{ route("churches.change", $church) }}" class="btn btn-primary">@lang("Choisir")</a>
								@endif
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Responsable') }}</th>
						<th>@lang("Actions")</th>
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
