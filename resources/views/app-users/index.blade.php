@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
    'title' => __('Liste des utilisateurs'),
    'page_name' => __('Liste des utilisateurs'),
    'breadcrumbs' => [__('Utilisateurs'), __('Liste')],
])

@section('content')

	<form method="POST" action="{{ route('app-users.search') }}">
		<div class="row my-2">
			<div class="col">
				@csrf
				<ul class="list-inline ms-auto mb-3">
					<li class="list-inline-item col-12 col-md-auto">
						<div class="form-group">
							<x-forms.label :content="__('Rechercher un Nom / Numéro')" for="search-query" required="0"/>
							<div class="form-search my-1">
								<i class="ti ti-search"></i>
								<input type="search" class="form-control"
											 placeholder="{{ __('Rechercher Rechercher un Nom / Numéro') }}" id="searchQuery"
											 name="search" value=""/>
							</div>
						</div>
					</li>
					<li class="list-inline-item col-12 col-md-auto">
						<div class="form-group">
							<x-forms.label :content="__('Statut du compte')" for="status" required="0"/>
							<select class="form-select my-1" name="status" id="status">
								<option value="*" @selected($oldValues['status'] === '*')>
									{{ __('Tous les comptes') }}
								</option>
								@foreach($status as $userStatus)
									<option value="{{ $userStatus->value }}" @selected($oldValues['status'] === $userStatus->value)>
										{{ $userStatus->translated() }}
									</option>
								@endforeach
							</select>
						</div>
					</li>
					<li class="list-inline-item col-12 col-md-auto">
						<div class="form-group">
							<x-forms.label :content="__('Familles d\'Impact')" for="impact-family" required="0"/>
							<select class="form-select my-1" name="impact_family" id="impact-family">
								<option value="*" @selected($oldValues['impact_family'] === '*')>
									{{ __("Toutes les familles d'impact") }}
								</option>
								@foreach($impactFamilies as $impactFamily)
									<option value="{{$impactFamily->id}}" @selected($oldValues['impact_family'] === $impactFamily->id)>
										{{ $impactFamily->name }}
									</option>
								@endforeach
							</select>
						</div>
					</li>
					<li class="list-inline-item col-12 col-md-auto">
						<div class="form-group">
							<x-forms.label :content="__('Départements')" for="department" required="0"/>
							<select class="form-select my-1" name="department" id="department">
								<option value="*" @selected($oldValues['department'] === '*')>{{ __('Tous les départements') }}</option>
								@foreach($departments as $department)
									<option value="{{$department->id}}" @selected($oldValues['department'] === $department->id)>
										{{ $department->name }}
									</option>
								@endforeach
							</select>
						</div>
					</li>
				</ul>
			</div>
			<div class="col-12 col-md-auto">
				<ul class="list-inline ms-auto my-1">
					<li class="list-inline-item align-bottom my-auto">
						<a href="#" class="d-inline-flex d-xxl-none btn btn-link-primary align-items-center"
							 data-bs-toggle="offcanvas" data-bs-target="#offcanvas_mail_filter">
							<i class="ti ti-filter f-16"></i> @lang('Filtrer')
						</a>
						<button href="#" type="submit" class="d-none d-xxl-inline-flex btn btn-link-primary align-items-center">
							<i class="ti ti-filter f-16"></i> @lang('Filtrer')
						</button>
					</li>
				</ul>
			</div>
		</div>
	</form>


	@if ($users->isNotEmpty())
		<div class="row">
			@foreach ($users as $user)
				<div class="col-sm-6 col-lg-6 col-xl-3" data-searcheable-user="{{ $user->slug }}" data-name="{{ $user->getFullName() }}" data-phone="{{ $user->phone }}">
					<div class="card product-card">
						<div class="card-img-top">
							<a href="{{ route('app-users.show', $user) }}">
								<img src="{{ Storage::url($user->getProfilePicture()) }}" alt="image"
										 class="img-prod img-fluid" style="object-fit: cover; width:100%"/>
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
@endsection

@section('script')
	<script>
		document.getElementById('searchQuery').addEventListener('input', event => {
            let query = event.target.value.toLowerCase();
          
            document.querySelectorAll('[data-searcheable-user]').forEach(userCard => {
              let name = userCard.getAttribute('data-name').toLowerCase();
              let phone = userCard.getAttribute('data-phone').toLowerCase();
          
              if (name.includes(query) || phone.includes(query)) {
                userCard.classList.remove('d-none');
              } else {
                userCard.classList.add('d-none');
              }
            });
          });
          
	</script>
@endsection
