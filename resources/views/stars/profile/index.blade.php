@extends('base', [
	'title' => __("Détail du compte"),
	'page_name' => $star->getFullName(),
	'breadcrumbs' => [
		'text' => __('Détail du compte'),
		$star->getFullName(),
		__('Profil')
	]
])

@section('content')
	<div class="card">
		<div class="card-body py-0">
			<ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
				<li class="nav-item">
					<a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab" href="#profile-1" role="tab"
						 aria-selected="true">
						<i class="ti ti-user me-2"></i>{{__("Profile")}}
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" id="profile-tab-2" data-bs-toggle="tab" href="#profile-2" role="tab"
						 aria-selected="true">
						<i class="ti ti-id me-2"></i>{{__("Mes validations")}}
					</a>
				</li>
			</ul>
		</div>
	</div>
	<div class="tab-content">
		@include('stars.profile._profile-tab')
		@include('stars.profile._validations-tab')
	</div>
@endsection
