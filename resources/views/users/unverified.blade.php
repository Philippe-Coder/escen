@extends('base', [
	'title' => __('Demandes de confirmation'),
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
					{{--					@dd($users->pluck('department_id'))--}}
					@php($authenticatedUser = auth()->user())
					@foreach($users as $key => $user)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $user->getFullName() }}</td>
							<td class="text-wrap">{{ $user->updated_at->translatedFormat('d F Y') }}</td>
							<td>
								<strong>@lang("Département")</strong>:
								<span
									class="{{ ($authenticatedUser->department_id && $authenticatedUser->department_id === $user->department_id) ? "text-indigo-900" : ""}}">
									{{ $user->department?->name ?? "--" }} <br>
								</span>
								<strong>@lang("Famille d'impact")</strong>:
								<span
									class="{{ $authenticatedUser->impact_family_id && $authenticatedUser->impact_family_id === $user->impact_family_id ? "text-blue-900" : ""}}">
									{{ $user->impactFamily?->name ?? "--" }} <br>
								</span>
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
