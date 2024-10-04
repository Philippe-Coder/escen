@php use Illuminate\Support\Facades\Storage; @endphp
<div class="tab-pane" id="profile-3" role="tabpanel" aria-labelledby="profile-tab-3">
	<div class="row">
		<div class="col-12">
			@if(($reservations = $user->reservations)->isEmpty())
				<x-empty-list/>
			@else
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table class="table mb-0">
								<thead>
								<tr>
									<th>{{__("Contexte")}}</th>
									<th>{{__("Initiateur")}}</th>
									<th class="text-center">{{__("Places")}}</th>
									<th></th>
								</tr>
								</thead>
								<tbody>
								@foreach($reservations as $reservation)
									<tr>
										<td>
											<div class="row">
												<div class="col-auto pe-0">
													<span class="badge bg-primary">{{ $reservation->trajet?->type->translated() }}</span>
												</div>
												<div class="col">
													<h5 class="mb-0">
														<a href="{{ route('activities.show', $activity = $reservation->trajet->activity) }}"
															 class="text-black">{{ $activity->name }}</a>
													</h5>
													<p class="text-muted f-12 mb-0">{{ formatDatetimeBasedOnLocale($activity->created_at) }}</p>
												</div>
											</div>
										</td>
										<td>
											<div class="row">
												<div class="col-auto pe-0">
													<img
														src="{{ Storage::url(($initiator = $reservation->trajet->initiator)->getProfilePicture()) }}"
														alt="user-profile-image"
														class="wid-40 rounded-circle">
												</div>
												<div class="col">
													<h5 class="mb-0">
														<a href="{{ route('app-users.show', $initiator) }}" class="text-black">
															{{ $initiator->getFullName() }}
														</a>
													</h5>
													<p class="text-muted f-12 mb-0">
														<a href="{{ route('vehicles.show', $vehicle = $reservation->trajet->vehicle) }}">
															{{ $vehicle->brand }} -
															{{ $vehicle->immatriculation }}
														</a>
													</p>
												</div>
											</div>
										</td>
										<td class="text-center">
											<b>{{__("Proposées")}}</b>: {{ $reservation->asked_places }} <br>
											{{--											<b>{{__("Pourvues")}}</b>: {{ $trajet->given_places }}--}}
										</td>
										<td class="text-end">
											<a href="{{ route('trips.show', $reservation->trajet) }}" class="avtar avtar-s btn-link-secondary">
												<i class="ti ti-eye f-18"></i>
											</a>
										</td>
									</tr>
								@endforeach
								</tbody>
							</table>
						</div>
					</div>
				</div>
			@endif
		</div>
	</div>
</div>
