@php use Illuminate\Support\Facades\Storage; @endphp
<div class="tab-pane" id="profile-2" role="tabpanel" aria-labelledby="profile-tab-2">
	<div class="row">
		<div class="col-12">
			@if($validated->isEmpty())
				<x-empty-list/>
			@else
				<div class="card">
					<div class="card-header text-end">
						<div class="form-group col-auto">
							<select class="form-select">
								<option selected>10</option>
								<option>25</option>
								<option>50</option>
								<option>100</option>
							</select>
						</div>
					</div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table mb-0">
								<thead>
								<tr>
									<th>{{__("utilisateur")}}</th>
									<th>{{__("Date de dépôt")}}</th>
									<th>{{__("Date de validation")}}</th>
								</tr>
								</thead>
								<tbody>
								@foreach($validated as $validation)
									<tr>
										<td>
											<div class="row">
												<div class="col-auto pe-0">
													<img src="{{ Storage::url($validation->getProfilePicture()) }}" alt="user-image"
															 class="wid-40 rounded-circle">
												</div>
												<div class="col">
													<h5 class="mb-0">{{ $validation->getFullName() }}</h5>
													<p class="text-muted f-12 mb-0">{{ $validation->email }}</p>
												</div>
											</div>
										</td>
										<td class="">{{ formatDatetimeBasedOnLocale($validation->created_at) }}</td>

										<td class="">{{ formatDatetimeBasedOnLocale($validation->validated_at) }}</td>
									</tr>
								@endforeach
								</tbody>
							</table>
							{{ $validated->links() }}
						</div>
					</div>
				</div>
			@endif
		</div>
	</div>
</div>
