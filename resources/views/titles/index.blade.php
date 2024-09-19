@extends('base', [
    'title' => __('Liste des titres'),
    'breadcrumbs' => [__('Titres'), __('Liste')],
    'page_name' => __('Liste des titres'),
])

@section('content')
	<div class="card">
		<div class="card-header text-end">
			<button data-pc-animate="blur" type="button" class="btn btn-primary" data-bs-toggle="modal"
							data-bs-target="#title-show-modal">
				@lang('Ajouter')
			</button>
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
					@foreach ($titles as $key => $title)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">{{ $title->name }}</td>
							<td>{{ $title->holders->count() . ' ' . __($title->holders->count() <= 1 ? __('Détenteur') : __('Détenteurs')) }}
							</td>
							<td class="text-wrap">{{ $formatedDate = formatDateBasedOnLocale($title->created_at) }}</td>
							<td class="text-center">
								<a href="{{ route('titles.show', $title) }}" type="button" aria-haspopup="true" style="font-size: 1.5rem">
									<i class="ph-duotone ph-eye"></i>
								</a>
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
		animatePcModal('animateModal')
	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
