@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
    'title' => __('Liste des utilisateurs'),
    'page_name' => __('Liste des utilisateurs'),
    'breadcrumbs' => [__('Utilisateurs'), __('Liste')],
])

@section('content')

    <div class="row my-2">
        <div class="col">
            <form method="POST" action="">
                @csrf
                <ul class="list-inline ms-auto mb-3">
                    <li class="list-inline-item">
                        <div class="form-search my-1">
                            <i class="ti ti-search"></i>
                            <input type="search" class="form-control"
                                placeholder="{{ __('Rechercher dans les marques et immatriculations') }}" id="searchInput"
                                name="search" value="" />
                        </div>
                    </li>
                    <li class="list-inline-item">
                        <select class="form-select my-1" name="type" id="type" onchange="this.form.submit()" >
                            <option value="all" selected>{{ __(' Types') }}</option>
                          
                                <option value="">
                                   
                                </option>
                           
                        </select>
                    </li>
                    <li class="list-inline-item">
                        <select class="form-select my-1" name="type" id="type" onchange="this.form.submit()">
                            <option value="all" selected>{{ __(' Famille d\'impact') }}</option>
                          
                                <option value="">
                                   
                                </option>
                           
                        </select>
                    </li>
                    <li class="list-inline-item">
                        <select class="form-select my-1" name="type" id="type" onchange="this.form.submit()">
                            <option value="all" selected>{{ __('Département') }}</option>
                          
                                <option value="">
                                   
                                </option>
                           
                        </select>
                    </li>
                    
                </ul>
            </form>

        </div>
        <div class="col-auto">
            <ul class="list-inline ms-auto my-1">

                <li class="list-inline-item align-bottom">
                    <a href="#" class="d-inline-flex d-xxl-none btn btn-link-primary align-items-center"
                        data-bs-toggle="offcanvas" data-bs-target="#offcanvas_mail_filter">
                        <i class="ti ti-filter f-16"></i> @lang('Filtrer')
                    </a>
                    <button href="#" class="d-none d-xxl-inline-flex btn btn-link-primary align-items-center">
                        <i class="ti ti-filter f-16"></i> @lang('Filtrer')
                    </button>
                </li>
            </ul>
        </div>


        @if ($users->isNotEmpty())
            <div class="row">
                @foreach ($users as $user)
                    <div class="col-sm-6 col-lg-6 col-xl-3">
                        <div class="card product-card">
                            <div class="card-img-top">
                                <a href="{{ route('app-users.show', $user) }}">
                                    <img src="{{ Storage::url($user->getProfilePicture()) }}" alt="image"
                                        class="img-prod img-fluid" style="object-fit: cover; width:100%" />
                                </a>
                                {{--	TODO À restaure pour la certification des comptes	--}}
                                <div class="card-body position-absolute end-0 top-0">
                                    <div class="form-check prod-likes">
                                        <input type="checkbox" class="form-check-input" @checked($user->validated_at)
                                            disabled readonly />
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
            <x-empty-list />
        @endif
    @endsection
