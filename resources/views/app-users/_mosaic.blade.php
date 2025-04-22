@php use Illuminate\Support\Facades\Storage; @endphp
<div class="tab-pane fade show active" id="pills-home" role="tabpanel" tabindex="0">
	@if ($users->isNotEmpty())
		<div class="row">
			@foreach ($users as $user)
				<div class="col-sm-6 col-lg-6 col-xl-3" data-searcheable-user="{{ $user->slug }}"
						 data-name="{{ $user->getFullName() }}" data-phone="{{ $user->phone }}">
					<div class="card product-card">
						<div class="card-img-top">
							<a href="{{ route('app-users.show', $user) }}">
								<img src="{{ Storage::url($user->getProfilePicture()) }}" alt="image"
										 class="img-prod img-fluid" style="object-fit: cover; width:100%" onerror="this.src = '{{ Storage::url("user_profiles/default.png") }}'"/>
							</a>
							{{--	TODO À restaure pour la certification des comptes	--}}
							<div class="card-body position-absolute end-0 top-0">
								<div class="form-check prod-likes">
									<input type="checkbox" class="form-check-input" @checked($user->validated_at)
									disabled readonly/>
									<i data-feather="user-check"
										 class="text-{{ $user->validated_at ? 'success' : 'danger' }}"></i>
								</div>
							</div>
						</div>
						<div class="card-body">
							<a href="{{ route('app-users.show', $user) }}">
								<p class="prod-content mb-0 text-muted">{{ $user->getFullName() }}
								</p>
							</a>
							<div class="d-flex align-items-center justify-content-between mt-2">
								<h4 class="mb-0 text-truncate"><b>{{ $user->church->name }}</b></h4>
								<div class="prod-color">{{ $user->phone }}</div>
							</div>
						</div>
					</div>
				</div>
			@endforeach
		</div>
		{{ $users->links() }}
	@else
		<x-empty-list/>
	@endif
</div>
