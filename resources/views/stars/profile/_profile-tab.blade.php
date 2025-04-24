<div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
  <div class="row">
    <div class="col-lg-4 col-xxl-3">
      <div class="card">
        <div class="card-body position-relative">
          <div class="text-center mt-3">
            <div class="chat-avtar d-inline-flex mx-auto">
							<span class="avtar bg-primary text-white rounded-circle img-fluid wid-70 mb-2">
									{{ ($fullName = str($user->getFullName()))->ucfirst()->charAt(0) . $fullName->after(' ')->charAt(0) }}
							</span>
            </div>
            <h5 class="mb-0">{{ $fullName }}</h5>
            <p class="text-muted text-sm">{{ $user->church->name }}</p>
            <hr class="my-3 border border-secondary-subtle">
            <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
              <i class="ti ti-mail me-2"></i>
              <p class="mb-0">{{ $user->email }}</p>
            </div>
            <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
              <i class="ti ti-phone me-2"></i>
              <p class="mb-0">{{ $user->phone }}</p>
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
                  <p class="mb-0">{{ $fullName }}</p>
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
                  <p class="mb-1 text-muted">{{ __("Date de création du compte") }}</p>
                  <p class="mb-0">{{ formatDateBasedOnLocale($user->created_at) }}</p>
                </div>
              </div>
            </li>
            <li class="list-group-item px-0">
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
					</ul>
				</div>
				<div class="card-footer text-center">
					<a href="{{ route("stars.timeline", $user) }}" class="btn btn-primary">@lang("Voir mon parcours")</a>
				</div>
			</div>
		</div>
	</div>
</div>
