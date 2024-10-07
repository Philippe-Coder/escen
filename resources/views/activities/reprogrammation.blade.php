@php @endphp
@extends('base', [
    'title' => __('Reprogrammation'),
    'page_name' => __('Liste des activités'),
    'breadcrumbs' => [__('Activités'), __('Liste')],
])

@section('content')

	@csrf
	<div class="card">
		<div class="card-header row text-end ">
			<div class="col-12 col-md-3 mb-3 mb-md-0">
				<div class="form-search">
					<i class="fa fa-search"></i>
					<input type="search" class="form-control" id="search">
				</div>
			</div>
			<div class="col-12 col-md-auto">
				<button href="{{ route('activities.create') }}" class="btn btn-primary" onclick="askForConfirmation();">
					{{ __('Reprogrammer les activités choisies') }}
				</button>
			</div>
		</div>
		<form action="{{ route('activities.store-reprogrammation') }}" method="post" id="form">
			@csrf
			<div class="card-body">
				<div class="table-responsive table-hover">
					<table class="table mb-0">
						<thead hidden="">
						<tr>
							<th></th>
							<th>MEMBER</th>
							<th class="text-end">STATUS</th>
							<th></th>
						</tr>
						</thead>
						<tbody>
						@forelse($activities as $key => $activity)
							<tr class="list-group-item-action"
									onclick="document.getElementById('activity-{{ $key }}').checked = !document.getElementById('activity-{{ $key }}').checked">
								<td>{{ $key+1 }}</td>
								<td class="text-wrap">
									<div class="row">
										<div class="col">
											<h5 class="mb-0">{{ $activity->name }}</h5>
											<p
												class="text-muted f-12 mb-0">{{ $activity->date->translatedFormat('D') .' '. formatDatetimeBasedOnLocale($activity->date) }}</p>
										</div>
									</div>
								</td>
								<td class="text-wrap">
									@if(($count = $activity->activityables->count()) !== 0)
										@if($count > 2)
											{{ $activity->departments()->count() }} @lang("Départements")&nbsp;|&nbsp;
											{{ $activity->impactFamilies()->count() }} @lang("Familles d'Impact")&nbsp;|&nbsp;
											{{ $activity->churches()->count() }} @lang("Églises")
										@else
											@foreach($activity->activityables as $activityable)
												{{$activityable->activityable->name}} @unless($loop->last)
													&nbsp;|&nbsp;
												@endunless
											@endforeach
										@endif
									@else
										@lang("Toute l'église")
									@endif
								</td>
								<td class="text-end">
									<div class="form-group mt-2">
										<input type="checkbox" name="activities[]" checked value="{{ $activity->slug }}"
													 id="activity-{{ $key }}">&nbsp;
										<x-forms.label :content="__('Reprogrammer')" for="activity-{{ $key }}" required="0"/>
									</div>
								</td>
							</tr>
						@empty
							<x-empty-list/>
						@endforelse
						</tbody>
					</table>
				</div>
			</div>
		</form>
		<div class="card-footer text-end">
			<button href="{{ route('activities.create') }}" class="btn btn-primary" onclick="askForConfirmation();">
				{{ __('Reprogrammer les activités choisies') }}
			</button>
		</div>
	</div>

@endsection

@section('script')
	<script>
		const askForConfirmation = () => {
			const swalWithBootstrapButtons = Swal.mixin({
				customClass: {
					confirmButton: 'btn btn-success',
					cancelButton: 'btn btn-danger'
				},
				buttonsStyling: false
			});

			swalWithBootstrapButtons
				.fire({
					title: "{{ __("Confirmer la décision")}}",
					text: "{{__("Cette action reprogrammera toutes ces activités sur la semaine prochaine !!!")}}",
					icon: 'warning',
					showCancelButton: true,
					confirmButtonText: "{{__('Oui, reprogrammer!')}}",
					cancelButtonText: "{{__('Non, annuler!')}}",
					reverseButtons: true
				})
				.then((result) => {
					result.isConfirmed && document.getElementById('form').submit();
				});
		};

		document.getElementById('search').addEventListener('input', event => {
			document.querySelectorAll('.list-group-item-action').forEach(row => {
				row.innerText.toLowerCase().includes(event.target.value.toLowerCase()) ? row.classList.remove('d-none') : row.classList.add('d-none');
			});
		});
	</script>
@endsection
