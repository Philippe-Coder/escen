<div class="tab-pane fade show active" id="pills-home" role="tabpanel" tabindex="0">
<div class="dt-responsive">
	<table id="myTable" class="table table-striped table-bordered nowrap">
		<thead>
		<tr>
			<th>#</th>
			<th>{{ __('Activité') }}</th>
			<th>{{ __('Initiateur de trajet') }}</th>
			<th>{{ __('Détails') }}</th>
			<th></th>
		</tr>
		</thead>
		<tbody>
		@foreach($trajets as $key => $trajet)
			<tr>
				<td class="text-wrap">{{ ++$key }}</td>
				<td class="text-wrap">
					<b>{{__("Nom")}}</b>: {{ $trajet->activity->name }} <br>
					<b>{{__("Date")}}</b>: {{ formatDateBasedOnLocale($trajet->activity->date) }}
				</td>
				<td class="text-wrap">
					<b>{{__("Initiateur")}}</b>: {{ $trajet->initiator->getFullName() }} <br>
					<b>{{__("Véhicule")}}</b>:
					{{ $trajet->vehicle->type->translated() }}, {{ $trajet->vehicle->brand }}
					, {{ $trajet->vehicle->model}}
					<br>
				</td>
				<td>
					{{ $trajet->places }} {{ __('Places')}} <br>
					{{ $trajet->reservations_count }} {{ __('Demandes')}}
				</td>
				<td class="text-center">
					<a href="{{ route('trips.show', $trajet) }}" class="btn btn-primary">
						{{__("Détails")}}
					</a>
				</td>
			</tr>
		@endforeach
		</tbody>
		<tfoot>
		<tr>
			<th>#</th>
			<th>{{ __('Activité') }}</th>
			<th>{{ __('Initiateur de trajet') }}</th>
			<th>{{ __('Détails') }}</th>
			<th></th>
		</tr>
		</tfoot>
	</table>
</div>
</div>
