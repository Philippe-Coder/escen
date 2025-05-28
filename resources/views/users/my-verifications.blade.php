@extends('base', [
	'title' => __('Mes validations'),
	'page_name' => __('Mes validations'),
	'breadcrumbs' => [
		__('Mes validations'),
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
						<th>{{ __('Nom & prénoms') }}</th>
						<th>{{ __('Informations') }}</th>
						<th>{{ __('Autres informations') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach($users as $key => $user)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap"><b>{{ $user->getFullName() }}</td>
							<td class="text-wrap">
								<strong>@lang("Département")</strong>:
								<span>
									{{ $user->department?->name ?? "--" }} <br>
								</span>
								<strong>@lang("Famille d'impact")</strong>:
								<span>
									{{ $user->impactFamily?->name ?? "--" }} <br>
								</span>
							</td>
							<td class="text-wrap">
								<b>{{ __('Date de validation') }}</b>: {{ $user->validated_at?->translatedFormat('d-m-Y ') }} <br>
								<b>{{ __('Heure de validation') }}</b>: {{ $user->validated_at?->translatedFormat(' H:i') }} <br>
							<td class="text-center">
								<a href="{{ route('users.show-verification', $user) }}" class="btn btn-primary">
									{{ __('Détails') }}
								</a>
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>#</th>
						<th>{{ __('Nom & prénoms') }}</th>
						<th>{{ __('Informations') }}</th>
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
