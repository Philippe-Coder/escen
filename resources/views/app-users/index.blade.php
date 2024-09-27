@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
    'title' => __('Liste des utilisateurs'),
    'page_name' => __('Liste des utilisateurs'),
    'breadcrumbs' => [__('Utilisateurs'), __('Liste')],
])

@section('content')
	<div class="col-12 file-manger-wrapper">
		<div class="row my-2">
			<form method="POST" action="{{ route('app-users.search') }}">
				<div class="row my-2">
					<div class="col-12 col-lg-9">
						@csrf
						<div class="row mb-3">
							<div class="col-12 col-md-6">
								<div class="form-group">
									<x-forms.label :content="__('Rechercher un nom ou numéro de téléphone')" for="search-query" required="0"/>
									<div class="form-search my-1">
										<i class="ti ti-search"></i>
										<input type="search" class="form-control"
													 placeholder="{{ __('Rechercher un nom ou numéro de téléphone') }}" id="searchQuery"
													 name="search" value=""/>
									</div>
								</div>
							</div>
							<div class="col-12 col-md-6">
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
							</div>
							<div class="col-12 col-md-6">
								<div class="form-group">
									<x-forms.label :content="__('Familles d\'Impact')" for="impact-family" required="0"/>
									<select class="form-select my-1" name="impact_family" id="impact-family">
										<option value="*" @selected($oldValues['impact_family'] === '*')>
											{{ __("Toutes les familles d'impact") }}
										</option>
										@foreach($impactFamilies as $impactFamily)
											<option
												value="{{$impactFamily->id}}" @selected($oldValues['impact_family'] === $impactFamily->id)>
												{{ $impactFamily->name }}
											</option>
										@endforeach
									</select>
								</div>
							</div>
							<div class="col-12 col-md-6">
								<div class="form-group">
									<x-forms.label :content="__('Départements')" for="department" required="0"/>
									<select class="form-select my-1" name="department" id="department">
										<option
											value="*" @selected($oldValues['department'] === '*')>{{ __('Tous les départements') }}</option>
										@foreach($departments as $department)
											<option value="{{$department->id}}" @selected($oldValues['department'] === $department->id)>
												{{ $department->name }}
											</option>
										@endforeach
									</select>
								</div>
							</div>
						</div>
					</div>
					<div class="col-12 col-lg-3 d-flex justify-content-between">
						<div class="my-auto col-6 col-md-6 col-lg-auto">
							<a href="#" class="d-inline-flex d-xxl-none btn btn-primary align-items-center"
								 data-bs-toggle="offcanvas" data-bs-target="#offcanvas_mail_filter">
								<i class="ti ti-filter f-16"></i> @lang('Filtrer')
							</a>
							<button href="#" type="submit" class="d-none d-xxl-inline-flex btn btn-primary align-items-center">
								<i class="ti ti-filter f-16"></i> @lang('Filtrer')
							</button>
						</div>
						<div class="my-auto col-6 col-md-6 col-lg-auto">
							<ul class="nav nav-pills nav-files" id="pills-tab" role="tablist">
								<li class="nav-item" role="presentation">
									<button type="button" class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home"
													role="tab" aria-controls="pills-home" aria-selected="true">
										<i class="ti ti-layout-grid"></i>
									</button>
								</li>
								<li class="nav-item" role="presentation">
									<button type="button" class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile"
													role="tab" aria-controls="pills-profile" aria-selected="false" tabindex="-1">
										<i class="ti ti-layout-list"></i>
									</button>
								</li>
							</ul>
						</div>
					</div>
				</div>
			</form>
		</div>


		<div class="tab-content" id="pills-tabContent">
			@include('app-users._mosaic')
			@include('app-users._list')
		</div>
	</div>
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
