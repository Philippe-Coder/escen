@php  @endphp
@extends('base', [
	'title' => __('Demandes de confirmation'),
	'page_name' => __('Demandes de confirmation'),
	'breadcrumbs' => [
		__('Demandes de confirmation'),
		__('Liste')
	]
])

@section('content')
	{{--	@dd($type === UserValidationStatutEnum::TEMPORALLY_REFUSED)--}}
	<div class="card">
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Identité') }}</th>
						<th>{{ __('Vérification') }}</th>
						<th>{{ __('Motif') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($users as $key => $user)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">
								{{__('Nom & prénoms')}}: {{ $user->getFullName() }} <br>
								{{__('Département')}}: {{ $user->department->name }} <br>
							</td>
							<td class="text-wrap">
								{{ __('Date de soumission') }}: {{ $user->created_at->translatedFormat('d F Y') }} <br>
								{{ __('Date de rejet') }}: {{ $user->validated_at->translatedFormat('d F Y') }} <br>
								{{ __('Par') }}: {{ $user->validator->getFullName() }} <br>
							</td>
							<td>{{ $user->motif }}</td>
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