@php use App\Enums\ActivityStatusEnum;use App\Enums\ProgramTypeEnum;use App\Enums\TypeRoleEnum;use Illuminate\Support\Str; @endphp
@extends('base', [
    'title' => __('Liste des activités'),
    'page_name' => __('Liste des activités'),
    'breadcrumbs' => [__('Activités'), __('Liste')],
])

@section('content')

	<div class="card">
		<div class="card-body p-3">
			<form action="{{ route('activities.search') }}" method="POST">
				@csrf
				<div class="d-sm-flex align-items-center">
					<ul class="list-inline me-auto my-1">
						<li class="list-inline-item col-12 col-md-auto">
							<x-forms.label :content="__('Du')" for="start" required="0"/>
							<div class="form-search">
								<i class="ph-duotone ph-calendar"></i>
								<input type="datetime-local" class="form-control no-calendar-icon" id="start" name="start"
											 value="{{old('start', $start ??'')}}"/>
							</div>
						</li>
						<li class="list-inline-item col-12 col-md-auto mt-3">
							<x-forms.label :content="__('Au')" for="end" required="0"/>
							<div class="form-search">
								<i class="ph-duotone ph-calendar"></i>
								<input type="datetime-local" class="form-control no-calendar-icon" id="end" name="end"
											 value="{{old('end',$end ??'')}}"/>
							</div>
						</li>
						<li class="list-inline-item col-12 col-md-auto mt-3">
							<x-forms.label :content="__('Direction')" for="direction" required="0"/>
							<select class="form-select" name="direction" id="direction">
								<option value="asc" @selected($direction ==="asc")>@lang('Ordre croissant')</option>
								<option value="desc" @selected($direction ==="desc")>@lang('Ordre décroissant')</option>
							</select>
						</li>
						<li class="list-inline-item col-12 col-md-auto mt-3">
							<x-forms.label :content="__('Direction')" for="direction" required="0"/>
							<select class="form-select" name="direction" id="direction">
								<option value="*" @selected($defaultStatus ==="*")>@lang('Tout')</option>
								@foreach($status as $_status)
									<option
										value="{{ $_status->value }}" @selected($defaultStatus === $_status->value )>{{ $_status->value }}</option>
								@endforeach
							</select>
						</li>
						<li class="list-inline-item col-12 col-md-auto mt-3">
							<x-forms.label :content="__('Type')" for="type" required="0"/>
							<select class="form-select" name="type" id="type">
								<option value="*" @selected($type ==="*")>@lang('Tous')</option>
								<option
									value="{{ ProgramTypeEnum::ORDINARY->value }}" @selected($type === ProgramTypeEnum::ORDINARY->value)>{{ ProgramTypeEnum::ORDINARY->translated() }}</option>
								<option
									value="{{ ProgramTypeEnum::EXTRAORDINARY->value }}" @selected($type === ProgramTypeEnum::EXTRAORDINARY->value)>{{ ProgramTypeEnum::EXTRAORDINARY->translated() }}</option>
							</select>
						</li>
					</ul>
					<ul class="list-inline ms-auto my-1">

						<li class="list-inline-item align-bottom">
							<button type="submit" class="d-inline-flex d-xxl-none btn btn-link-primary align-items-center"
											data-bs-toggle="offcanvas" data-bs-target="#offcanvas_mail_filter">
								<i class="ti ti-filter f-16"></i> @lang('Filtrer')
							</button>
							<button class="d-none d-xxl-inline-flex btn btn-link-primary align-items-center">
								<i class="ti ti-filter f-16"></i> @lang('Filtrer')
							</button>
						</li>
					</ul>
				</div>
			</form>
		</div>
	</div>


	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route('activities.create') }}" class="btn btn-primary">
				{{ __('Ajouter une activité') }}
			</a>
		</div>
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>@lang('Date et lieu')</th>
						<th>{{ __('Description') }}</th>
						<th></th>
					</tr>
					</thead>
					<tbody>
					@foreach ($activities as $key => $activity)
						<tr
							class="{{ $activity->status === ActivityStatusEnum::PASSED ? 'table-secondary' : ($activity->status === ActivityStatusEnum::CANCELED ? 'table-danger' : 'table-success' ) }}">
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">
								<b>{{ __('Nom') }}</b>: {{ $activity->name }} <br>
								<b>{{ __('Programme') }}</b>: {{ $activity->program->name }} <br>
								<b>{{ __('Date de publication') }}</b>: {{ $activity->published_at ? formatDatetimeBasedOnLocale($activity->published_at) :  "--" }} <br>
								@if(auth()->user()->role->isAbove(TypeRoleEnum::ADMIN))
									<b>{{ __('Publié par') }}</b>: {{ $activity->publishedBy?->getFullName() ?? "--" }}
								@endif
							</td>
							<td class="text-wrap col-auto">
								<b>{{ __('Lieu') }}</b>: {{ $activity->location->name }} <br>
								<b>{{ __('Début') }}</b>: {{ formatDatetimeBasedOnLocale($activity->date) }}<br>
								<b>{{ __('Fin') }}</b>: {{ $activity->end_datetime ? formatDatetimeBasedOnLocale($activity->end_datetime) : '-' }}
								<br>
								<b>{{ __('Salle') }}</b>: {{ ($activity->room?->name  ?? '--') }}
							</td>
							<td class="text-wrap">{!! Str::limit($activity->content, 75) !!}</td>
							<td class="text-center">
								<span id="btnGroupDrop1" type="button" data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false">
										<i class="ph-duotone ph-dots-three-outline"></i>
								</span>
								<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
									<x-show-dropdown-item route="{{ route('activities.show', $activity) }}"/>
									<x-edit-dropdown-item route="{{ route('activities.edit', $activity) }}"/>
									<x-delete-dropdown-item
										onclick="showDeleteModal('{{ route('activities.destroy', $activity) }}')"/>
									@if($activity->status === ActivityStatusEnum::COMING)
										<a class="dropdown-item" href="javascript:void(0);" data-pc-animate="blur"
											 class="btn btn-primary" data-bs-toggle="modal"
											 data-bs-target="#cancelActivityModal"
											 onclick="showCancelModal('{{ $activity->name }}', '{{ route("activities.cancel", $activity) }}')">
											<i class="ph-duotone ph-x-square"></i> @lang("Annuler")
										</a>
									@endif
								</div>
							</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
					<tr>
						<th>#</th>
						<th>{{ __('Nom') }}</th>
						<th>@lang('Date et lieu')</th>
						<th>{{ __('Description') }}</th>
						<th></th>
					</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>

	@include("activities._cancel-modal")

@endsection

@section('script')
	@include('partials._dt-scripts')

	<script>
		var animateModal = document.getElementById('animateModal');
		animateModal.addEventListener('show.bs.modal', function (event) {
			var button = event.relatedTarget;
			var recipient = button.getAttribute('data-pc-animate');
			animateModal.classList.add('anim-' + recipient);
			if (recipient == 'let-me-in' || recipient == 'make-way' || recipient == 'slip-from-top') {
				document.body.classList.add('anim-' + recipient);
			}
		});
		animateModal.addEventListener('hidden.bs.modal', function (event) {
			removeClassByPrefix(animateModal, 'anim-');
			removeClassByPrefix(document.body, 'anim-');
		});

		function removeClassByPrefix(node, prefix) {
			for (let i = 0; i < node.classList.length; i++) {
				let value = node.classList[i];
				if (value.startsWith(prefix)) {
					node.classList.remove(value);
				}
			}
		}

		function showCancelModal(activityName, url) {
			document.getElementById("activity-cancel-form").setAttribute("action", url);
			document.getElementById("activity-name").innerText = activityName;
		}
	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
