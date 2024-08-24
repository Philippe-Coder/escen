@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
	'title' => __('Liste des utilisateurs'),
	'page_name' => __('Liste des utilisateurs'),
	'breadcrumbs' => [
		__('Utilisateurs'),
		__('Liste')
	]
])

@section('content')
	@if($users->isNotEmpty())
		<div class="row">
			@foreach ($users as $user)
				<div class="col-sm-6 col-xl-3">
					<div class="card product-card">
						<div class="card-img-top">
							<a href="{{ route('app-users.show', $user) }}">
								<img src="{{ Storage::url($user->images->first()->image_path) }}" alt="image"
										 class="img-prod img-fluid"/>
							</a>
							{{--	TODO À restaure pour la certification des comptes	--}}
							<div class="card-body position-absolute end-0 top-0">
								<div class="form-check prod-likes">
									<input type="checkbox" class="form-check-input" @checked($user->validated_at) disabled readonly/>
									<i data-feather="user-check" class="prod-likes-icon"></i>
								</div>
							</div>
							{{--<div class="btn-prod-cart card-body position-absolute end-0 bottom-0">
								<div class="btn btn-warning">
									<svg class="pc-icon">
										<use xlink:href="#custom-bag"></use>
									</svg>
								</div>
							</div>--}}
						</div>
						<div class="card-body">
							<a href="{{ route('app-users.show', $user) }}">
								<p class="prod-content mb-0 text-muted">{{ $user->getFullName() }}</p>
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
