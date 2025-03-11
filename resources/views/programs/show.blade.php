@extends('base', [
	'title' => __("Détails d'un programme"),
	'page_name' => __("Détails d'un programme"),
	'breadcrumbs' => [
		__('Activités') => [
			'url' => route('programs.index'),
			'text' => __('Programmes')
		],
		$program->name,
		__('Détails')
	]
])

@section('content')
	<div class="card">
		<div class="card-header text-end">
			<a href="{{ route('activities.create', ['program' => $program]) }}" class="btn btn-primary">
				@lang("Ajouter une activité")
			</a>

			<a href="{{ route('programs.edit', $program) }}" class="btn btn-primary">
				@lang("Modifier")
			</a>

			<button class="btn btn-danger" onclick="showDeleteModal('{{ route('programs.destroy', $program  ) }}')">
				@lang("Supprimer")
			</button>
		</div>
		<div class="card-body row">
			<div class="form-group col-md-6">
				<x-forms.label :content="__('Nom du programme')" for="name" required="0"/>
				<input class="form-control" name="name" id="name" placeholder="{{ __('') }}"
							 value="{{ ( $program->name) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Thème du programme')" for="theme" required="0"/>
				<input class="form-control" name="theme" id="theme"
							 value="{{ ($program->theme) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Type du programme')" for="type" required="0"/>
				<input class="form-control" name="type" id="type"
							 value="{{ ($program->type?->value) }}" readonly>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Église')" for="church" required="0"/>
				<input class="form-control" name="church" id="church"
							 value="{{ ($program->church->name) }}" readonly>
			</div>

			<div class="form-group col-md-6 col-lg-3">
				<x-forms.label :content="__('Jour habituel')" for="day" required="0"/>
				<input class="form-control" id="day" value="{{ $program->day?->getName() ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-6 col-lg-3">
				<x-forms.label :content="__('Salle')" for="room" required="0"/>
				<input class="form-control" id="room" value="{{ $program->room?->name ?? "--" }}" readonly>
			</div>

			<div class="form-group col-md-6 col-lg-3">
				<x-forms.label :content="__('Heure de début ')" for="start_hour" required="0"/>
				<input class="form-control" id="start_hour"
							 value="{{$program->start_hour ? formatTimeBasedOnLocale($program->start_hour) : "--" }}" readonly>
			</div>

			<div class="form-group col-md-6 col-lg-3">
				<x-forms.label :content="__('Heure de début ')" for="end_hour" required="0"/>
				<input class="form-control" id="end_hour"
							 value="{{$program->end_hour ? formatTimeBasedOnLocale($program->end_hour) : "--" }}" readonly>
			</div>

			<div class="form-group col-lg-6">
				<x-forms.label :content="__('Type')" for="activity-type" :required="0"/>
				<div class="col-12 row">
					<div class="col-6">
						<div class="form-check form-check-inline">
							<input class="form-check-input" name="types[]" type="checkbox"
										 @checked(old('is_in_person', collect($program->types ?? [])->contains('in_person'))) disabled
										 id="in-person">
							<label class="form-check-label" for="in-person"> @lang("En présentiel") </label>
						</div>
					</div>
					<div class="col-6">
						<div class="form-check form-check-inline">
							<input class="form-check-input" name="types[]" type="checkbox"
										 @checked(old('is_online',  collect($program->types ?? [])->contains('is_online'))) disabled
										 id="online">
							<label class="form-check-label" for="online"> @lang("En ligne") </label>
						</div>
					</div>
				</div>
			</div>

			<div class="form-group col-md-6">
				<x-forms.label :content="__('Prochaine séance')" for="church" required="0"/>
				@isset($program->nextPlanning()->startDateTime)
					<input class="form-control" name="church" id="church"
								 value="{{ formatDatetimeBasedOnLocale(($nextPlanning = $program->nextPlanning())?->startDateTime) . " - " . formatTimeBasedOnLocale($program->nextPlanning()?->endDateTime) }}"
								 readonly>
				@else
					<input class="form-control" name="church" id="church" value="--" readonly>
				@endif
			</div>

			<h5>@lang("Liste des activités")</h5>
			<hr>
			@if($program->activities->isNotEmpty())
				<div class="accordion accordion-flush mt-3" id="activities-accordion">
					@foreach($program->months as $month => $activities)
						<div class="accordion-item">
							<h2 class="accordion-header" id="flush-heading-{{$monthSlug = str($month)->slug()}}">
								<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
												data-bs-target="#flush-collapse{{$monthSlug}}" aria-expanded="false"
												aria-controls="flush-collapse{{$monthSlug}}">
									{{ $month }}
								</button>
							</h2>
							<div id="flush-collapse{{$monthSlug}}" class="accordion-collapse collapse"
									 aria-labelledby="flush-heading-{{$monthSlug}}"
									 data-bs-parent="#activities-accordion">
								<div class="table-responsive">
									<table class="table mb-0">
										<thead hidden="">
										<tr>
											<th>MEMBER</th>
											<th>ROLE</th>
											<th class="text-end">STATUS</th>
											<th></th>
										</tr>
										</thead>
										<tbody>
										@forelse($activities as $activity)
											<tr @class([$activity->date->isBefore(today()) ? "bg-gray-400" : ''])>
												<td>
													<div class="row">
														<div class="col">
															<h5 class="mb-0">{{$activity->name}}</h5>
															<p class="text-muted f-12 mb-0">{{ formatDatetimeBasedOnLocale($activity->date) }}</p>
														</div>
													</div>
												</td>
												<td>
													<div class="row">
														<div class="col">
															<h5 class="mb-0">{{ $activity->location->name }}</h5>
															<p class="text-muted f-12 mb-0"></p>
														</div>
													</div>
												</td>
												<td class="text-end">
													<span class="badge bg-success">{{ $activity->trajets_count }}</span> @lang("Réservations")
												</td>
												<td class="text-end">
													<a href="{{ route('activities.show', $activity) }}" class="avtar avtar-s btn-link-secondary">
														<i class="ti ti-external-link f-18"></i>
													</a>
												</td>
											</tr>
										@empty
											<x-empty-table/>
										@endforelse
										</tbody>
									</table>
								</div>
							</div>
						</div>
					@endforeach
				</div>
			@else
				<x-empty-list/>
			@endif
		</div>
	</div>

@endsection
