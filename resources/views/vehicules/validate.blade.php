@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
    'title' => __('Validation des vehicules'),
    'page_name' => __('Validation des vehicules'),
    'breadcrumbs' => [__('Validation des vehicules'), __('Valider')],
])

@section('content')
    {{-- @dd($vehicule->images) --}}

    <div class="card">
        <div class="card-body py-0">
            <ul class="nav nav-tabs profile-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="profile-tab-1" data-bs-toggle="tab" href="#profile-1" role="tab"
                        aria-selected="true">
                        <i class="ti ti-user me-2"></i>Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab-2" data-bs-toggle="tab" href="#profile-2" role="tab"
                        aria-selected="true">
                        <i class="ti ti-file-text me-2"></i>Personal Details
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab-3" data-bs-toggle="tab" href="#profile-3" role="tab"
                        aria-selected="true">
                        <i class="ti ti-id me-2"></i>My Account
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab-4" data-bs-toggle="tab" href="#profile-4" role="tab"
                        aria-selected="true">
                        <i class="ti ti-lock me-2"></i>Change Password
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab-5" data-bs-toggle="tab" href="#profile-5" role="tab"
                        aria-selected="true">
                        <i class="ti ti-users me-2"></i>Role
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="profile-tab-6" data-bs-toggle="tab" href="#profile-6" role="tab"
                        aria-selected="true">
                        <i class="ti ti-settings me-2"></i>Settings
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="tab-content">
        <div class="tab-pane show active" id="profile-1" role="tabpanel" aria-labelledby="profile-tab-1">
            <div class="row">
                <div class="col-lg-4 col-xxl-3">
                    <div class="card">
                        <div class="card-body position-relative">
                            <div class="text-center mt-3">
                                <div class="chat-avtar d-inline-flex mx-auto">
                                    <img class="rounded-circle img-fluid wid-70"
                                        src="{{ asset('assets/images/user/avatar-5.jpg') }}" alt="User image">
                                </div>
                                <h5 class="mb-0">{{ $vehicule->user->getFullName() }}</h5>
                                <hr class="my-3 border border-secondary-subtle">


                                <hr class="my-3 border border-secondary-subtle">
                                <h5 class="mt-4 mb-3 f-w-500">{{ __('Information supplémentaire') }}</h5>

                                <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                    <i class="ti ti-mail me-2"></i>
                                    <p class="mb-0">{{ $vehicule->user->email }}</p>
                                </div>

                                <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                    <i class="ti ti-phone me-2"></i>
                                    <p class="mb-0">{{ $vehicule->user->phone }}</p>
                                </div>

                                <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                    <i class="fas fa-venus-mars me-2"></i>
                                    <p class="mb-0">{{ $vehicule->user->gender }}</p>
                                </div>

                                <hr class="my-3 border border-secondary-subtle">
                                <h5 class="mt-4 mb-3 f-w-500">{{ __('Information supplémentaire') }}</h5>
                                <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                    <i class="fas fa-venus-mars me-2"></i>
                                    <p class="mb-0">{{ __('Reference') }}&nbsp;: {{ $vehicule->brand }} </p>
                                </div>

                                <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                    <i class="fas fa-venus-mars me-2"></i>
                                    <p class="mb-0">{{ __('Date délivrance') }}&nbsp;: {{ $vehicule->model }}</p>
                                </div>

                                <div class="d-inline-flex align-items-center justify-content-start w-100 mb-3">
                                    <i class="fas fa-venus-mars me-2"></i>
                                    <p class="mb-0">{{ __('Date expiration') }}&nbsp;:
                                        {{ $vehicule->immatriculation }}</p>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8 col-xxl-9">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="sticky-md-top product-sticky">
                                        <div id="carouselExampleCaptions" class="carousel slide ecomm-prod-slider"
                                            data-bs-ride="carousel">
                                            <div class="carousel-inner bg-light rounded position-relative">
                                                <div class="card-body position-absolute bottom-0 end-0">
                                                    <ul class="list-inline ms-auto mb-0 prod-likes">
                                                        <li class="list-inline-item m-0">
                                                            <a href="#"
                                                                class="avtar avtar-xs text-white text-hover-primary">
                                                                <i class="ti ti-zoom-in f-18"></i>
                                                            </a>
                                                        </li>
                                                        <li class="list-inline-item m-0">
                                                            <a href="#"
                                                                class="avtar avtar-xs text-white text-hover-primary">
                                                                <i class="ti ti-zoom-out f-18"></i>
                                                            </a>
                                                        </li>
                                                        <li class="list-inline-item m-0">
                                                            <a href="#"
                                                                class="avtar avtar-xs text-white text-hover-primary">
                                                                <i class="ti ti-rotate-clockwise f-18"></i>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>

                                                @foreach ($vehicule->images as $key => $image)
                                                    <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                                        <img src="{{ Storage::url($image->image_path) }}"
                                                            class="d-block w-100" alt="{{ $image->type }}" />
                                                    </div>
                                                @endforeach
                                            </div>
                                            <ol
                                                class="carousel-indicators position-relative product-carousel-indicators my-sm-3 mx-0">
                                                @foreach ($vehicule->images as $key => $image)
                                                    <li data-bs-target="#carouselExampleCaptions"
                                                        data-bs-slide-to="{{ $key }}"
                                                        class="w-25 h-auto {{ $key == 0 ? 'active' : '' }}">
                                                        <img src="{{ Storage::url($image->image_path) }}"
                                                            class="d-block wid-50 rounded" alt="Product images" />
                                                    </li>
                                                @endforeach
                                            </ol>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5 class="my-3">{{ $vehicule->brand . ' ' . $vehicule->immatriculation }}</h5>

                                    <h5 class="mt-4 mb-3 f-w-500">{{ __('Information supplémentaire') }}</h5>
                                    <ul>
                                        <li class="mb-2">{{ __('Marque') }}&nbsp;: {{ $vehicule->brand }} </li>
                                        <li class="mb-2">{{ __('Model') }}&nbsp;: {{ $vehicule->model }}</li>
                                        <li class="mb-2">{{ __('Immatriculation') }}&nbsp;:
                                            {{ $vehicule->immatriculation }}</li>
                                        <li class="mb-2">{{ __('Couleur') }}&nbsp;: {{ $vehicule->color }}</li>
                                    </ul>

                                    <h5 class="mt-4 mb-3 f-w-500">{{ __('TVM') }}</h5>
                                    <ul>
                                        <li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicule->brand }} </li>
                                        <li class="mb-2">{{ __('Date délivrance') }}&nbsp;: {{ $vehicule->model }}</li>
                                        <li class="mb-2">{{ __('Date expiration') }}&nbsp;:
                                            {{ $vehicule->immatriculation }}</li>
                                    </ul>

                                    <h5 class="mt-4 mb-3 f-w-500">{{ __('Assurance') }}</h5>
                                    <ul>
                                        <li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicule->brand }} </li>
                                        <li class="mb-2">{{ __('Date délivrance') }}&nbsp;: {{ $vehicule->model }}</li>
                                        <li class="mb-2">{{ __('Date expiration') }}&nbsp;:
                                            {{ $vehicule->immatriculation }}</li>
                                    </ul>

                                    <h5 class="mt-4 mb-3 f-w-500">{{ __('Controle technique') }}</h5>
                                    <ul>
                                        <li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicule->brand }} </li>
                                        <li class="mb-2">{{ __('Date délivrance') }}&nbsp;: {{ $vehicule->model }}</li>
                                        <li class="mb-2">{{ __('Date expiration') }}&nbsp;:
                                            {{ $vehicule->immatriculation }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('partials._previewer')
@endsection

@section('script')
    <script>
        const validationText = "{!! getSentence('account-validation-confirm-message') !!}";
        const unValidationText = "{!! getSentence('account-unValidation-confirm-message') !!}";

        let decisionInput = document.getElementById('decision');
        let decisionText = document.getElementById('decision-text');
        let decisionTitle = document.getElementById('decision-title');
        let decisionGroup = document.getElementById('decision-group');
        let decisionType = document.getElementById('decision-type');
        let decisionMotif = document.getElementById('decision-motif');

        function validate() {
            decisionInput.value = "1";
            decisionText.innerText = validationText;
            decisionTitle.innerText = '{{ __('Confirmer la création du compte') }}' + " :";
            decisionGroup.style.display = 'none';
            decisionType.selectedIndex = 0;
            decisionMotif.value = null;
        }

        function unValidate() {
            decisionInput.value = "0";
            decisionText.innerText = unValidationText;
            decisionTitle.innerText = '{{ __('Refuser la création du compte') }}' + " :";
            decisionGroup.style.display = 'block';
        }
    </script>
@endsection
