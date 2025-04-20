@extends('base', [
	'title' => __('Demandes de confirmationssss'),
	'page_name' => __('Demandes de confirmation'),
	'breadcrumbs' => [
		__('Demandes de confirmation'),
		__('Liste')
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
						<th>{{ __('Date de soumission') }}</th>
						<th>{{ __('Département') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($users as $key => $user)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $user->getFullName() }}</td>
							<td class="text-wrap">{{ $user->updated_at->translatedFormat('d F Y') }}</td>
							<td>
								<strong>@lang("Département")</strong>: {{ $user->department?->name ?? "--" }} <br>
								<strong>@lang("Famille d'impact")</strong>: {{ $user->impactFamily?->name ?? "--" }}
							</td>
							<td class="text-center">
								<a href="{{ route('users.show-verification', $user) }}" class="btn btn-primary">
									{{ __('Traiter') }}
								</a>
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>{{ __('Date de soumission') }}</th>
						<th>{{ __('Département') }}</th>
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
