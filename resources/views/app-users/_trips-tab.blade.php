@php use Illuminate\Support\Facades\Storage; @endphp
<div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
	<div class="row">
		<div class="col-12">
			@if(($trajets = $user->trajets)->isEmpty())
				<x-empty-list/>
			@else
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table class="table mb-0">
								<thead>
								<tr>
									<th>{{__("Contexte")}}</th>
									<th>{{__("Véhicule")}}</th>
									<th class="text-center">{{__("Places")}}</th>
									<th></th>
								</tr>
								</thead>
								<tbody>
								@foreach($trajets as $trajet)
									<tr>
										<td>
											<div class="row">
												<div class="col-auto pe-0">
													<img src="{{ Storage::url(($activity = $trajet->activity)->getImage()->image_path) }}"
															 alt="user-image"
															 class="wid-40 rounded-circle" hidden="">
													<span class="badge bg-primary">{{ $trajet->type->translated() }}</span>
												</div>
												<div class="col">
													<h5 class="mb-0">
														<a href="{{ route('activities.show', $activity) }}" class="text-black">{{ $activity->name }}</a>
													</h5>
													<p class="text-muted f-12 mb-0">{{ formatDatetimeBasedOnLocale($activity->created_at) }}</p>
												</div>
											</div>
										</td>
										<td>
											<div class="row">
												<div class="col-auto pe-0">
													<img src="{{ Storage::url(($vehicle = $trajet->vehicle)->getImage()->image_path) }}"
															 alt="vehicle-image"
															 class="wid-40 rounded-circle">
												</div>
												<div class="col">
													<h5 class="mb-0">
														<a href="{{ route('vehicles.show', $vehicle) }}" class="text-black">
															{{ $vehicle->brand }} {{ $vehicle->model }}
														</a>
													</h5>
													<p class="text-muted f-12 mb-0">{{ $vehicle->immatriculation }}</p>
												</div>
											</div>
										</td>
										<td class="text-center">
											<b>{{__("Proposées")}}</b>: {{ $trajet->places }} <br>
											<b>{{__("Pourvues")}}</b>: {{ $trajet->given_places }}
										</td>
										<td class="text-end">
											<a href="#" class="avtar avtar-s btn-link-secondary">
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
