@php use App\Enums\GenderEnum;use Illuminate\Support\Facades\Storage; @endphp
{{--@dd($user)--}}
<div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
	<div class="row">
		<div class="col-lg-4 col-xxl-3">
			<div class="card">
				<div class="card-body position-relative">
					<div class="position-absolute end-0 top-0 p-3">
						{{--								<span class="badge bg-primary">Pro</span>--}}
					</div>
					<div class="text-center mt-3">
						<div class="chat-avtar d-inline-flex mx-auto"  data-lightbox="{{Storage::url($user->getProfilePicture())}}">
							<img class="rounded-circle img-fluid wid-70" src="{{Storage::url($user->getProfilePicture())}}"
									 alt="{{ $user->getFullName() }}-profile-image" onerror="this.src = '{{ Storage::url("user_profiles/default.png") }}';
									 this.parent.setAttribute('data-lightbox', '{{ Storage::url("user_profiles/default.png") }}');
									 ">
						</div>
						<h5 class="mb-0">{{ $user->getFullName() }}</h5>
						<p class="text-muted text-sm">{{ $user->church->name }}</p>
						<hr class="my-3 border border-secondary-subtle">
						<div class="row g-3">
							<div class="col-4">
								<h5 class="mb-0">{{ $user->trajets()->count() }}</h5>
								<small class="text-muted">{{__("Propositions de trajet")}}</small>
							</div>
							<div class="col-4 border border-top-0 border-bottom-0">
								<h5 class="mb-0">{{ $user->reservations()->count() }}</h5>
								<small class="text-muted">{{ __("Demandes de réservation") }}</small>
							</div>
{{--							@dd($user->appliquant_rates_count)--}}
							<div class="col-4">
								<h5 class="mb-0">
									{{
											$receivedAvgRate = (!$user->initiator_score_count ? 0 : $user->initiator_score_sum/$user->initiator_score_count)
									}} / 5
								</h5>
								<small class="text-muted">{{__("Score moyen")}}</small>
							</div>
						</div>
						<hr class="my-3 border border-secondary-subtle">
						<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
							<i class="ti ti-mail me-2"></i>
							<p class="mb-0">
								<a href="mailto:{{ $user->email }}" class="text-black">{{ $user->email }}</a>
							</p>
						</div>
						<div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
							<i class="ti ti-phone me-2"></i>
							<p class="mb-0">
								<a href="tel:{{ $user->phone }}" class="text-black">{{ $user->phone }}</a>
							</p>
						</div>
					</div>
				</div>
			</div>
			<div class="card">
				<div class="card-header">
					<h5>{{ __("Scores") }}</h5>
				</div>
				<div class="card-body">
					<div class="row align-items-center mb-3">
						<div class="col-sm-6 col-md-5  mb-2 mb-sm-0">
							<p class="mb-0">{{ __($user->gender === GenderEnum::MALE ? "Passager" : "Passagère") }}</p>
						</div>
						<div class="col-sm-6 col-md-auto">
							<div class="d-flex align-items-center">
								<div class="flex-grow-1 me-3">
									<x-star-component
										:count="!$user->appliquant_score_sum ? 0 : $user->appliquant_score_sum/$user->appliquant_score_count"
										:showCount="!$user->appliquant_score_sum ? 0 : $user->appliquant_score_sum/$user->appliquant_score_count"
									/>
								</div>
								<div class="ml-auto flex-shrink-0 text-end">
									<p class="mb-0 text-muted">{{$user->appliquant_score_count}} votes</p>
								</div>
							</div>
						</div>
					</div>
					<div class="row align-items-center mb-3">
						<div class="col-sm-6 col-md-5 mb-2 mb-sm-0">
							<p class="mb-0">{{__("Conducteur")}}</p>
						</div>
						<div class="col-sm-6 col-md-auto">
							<div class="d-flex align-items-center">
								<div class="flex-grow-1 me-3">
									<x-star-component
										:count="$receivedAvgRate"
										:showCount="$receivedAvgRate"
									/>
								</div>
								<div class="ml-auto flex-shrink-0 text-end">
									<p class="mb-0 text-muted">{{$user->initiator_score_count}} votes</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-8 col-xxl-9">
			{{--	Informations personnelles	--}}
			<div class="card">
				<div class="card-header">
					<h5>{{__("Informations personnelles")}}</h5>
				</div>
				<div class="card-body">
					<ul class="list-group list-group-flush">
						<li class="list-group-item px-0 pt-0">
							<div class="row">
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{__("Nom et prénoms")}}</p>
									<p class="mb-0">{{ $user->getFullName() }}</p>
								</div>
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{__("Téléphone")}}</p>
									<p class="mb-0">{{ $user->phone }}</p>
								</div>
							</div>
						</li>
						<li class="list-group-item px-0">
							<div class="row">
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{ __("Adresse mail") }}</p>
									<p class="mb-0">{{ $user->email }}</p>
								</div>
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{ __("Genre") }}</p>
									<p class="mb-0">{{$user->gender->translated()}}</p>
								</div>
							</div>
						</li>
					</ul>
				</div>
			</div>

			{{--  Églises  --}}
			<div class="card">
				<div class="card-header">
					<h5>{{__("Communauté")}}</h5>
				</div>
				<div class="card-body">
					<ul class="list-group list-group-flush">
						<li class="list-group-item px-0 pt-0">
							<div class="row">
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{__("Campus")}}</p>
									<p class="mb-0">{{ $user->church->name }}</p>
								</div>
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{__("Département")}}</p>
									<p class="mb-0">{{$user->department?->name ?? '-'}}</p>
								</div>
							</div>
						</li>

						<li class="list-group-item px-0">
							<div class="row">
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{__("Famille d'Impact")}}</p>
									<p class="mb-0">{{ $user->impactFamily?->name ?? '-' }}</p>
								</div>
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{__("Responsable de la Famille d'Impact")}}</p>
									<p class="mb-0">{{$user->impactFalimy?->leader?->name ?? '-'}}</p>
								</div>
							</div>
						</li>
					</ul>
				</div>
			</div>

			{{-- Validation	--}}
			<div class="card">
				<div class="card-header">
					<h5>{{__("Compte")}}</h5>
				</div>
				<div class="card-body">
					<ul class="list-group list-group-flush">
						<li class="list-group-item px-0 pt-0">
							<div class="row">
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{ __("Date de création du compte") }}</p>
									<p class="mb-0">{{ formatDateBasedOnLocale($user->created_at) }}</p>
								</div>
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{__("Date de validation du compte")}}</p>
									<p class="mb-0">{{ $user->validated_at ? formatDateBasedOnLocale($user->validated_at) : '-' }}</p>
								</div>
							</div>
						</li>
						<li class="list-group-item px-0">
							<div class="row">
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted">{{__("Validateur")}}</p>
									<p class="mb-0">{{ $user->validator?->getFullName() ?? '-' }}</p>
								</div>
								<div class="col-md-6 mb-2 mb-md-0">
									<p class="mb-1 text-muted"></p>
									<p class="mb-0">
										@unless($user->admin_id)
											<a href="{{ route('users.show-verification', $user) }}" class="btn btn-primary">
												{{__("Cliquez-ici pour valider son compte")}}
											</a>
										@endunless
									</p>
								</div>
							</div>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</div>
