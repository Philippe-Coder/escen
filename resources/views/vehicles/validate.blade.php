@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
    'title' => __('Validation des vehicules'),
    'page_name' => __('Validation des vehicules'),
    'breadcrumbs' => [__('Validation des vehicules'), __('Valider')],
])

@section('content')
    <form action="{{ route('vehicles.store-verification', $vehicule) }}" method="post">
        @csrf @method('patch')
        <input type="hidden" name="decision" id="decision">

        <div class="row">
            <div class="col-lg-4 col-xxl-4">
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
                                <p class="mb-0">{{ __("Date d'expiration") }}&nbsp;:
                                    {{ $vehicule->immatriculation }}</p>
                            </div>

                            <hr class="my-3 border border-secondary-subtle">
                            <h5 class="mt-4 mb-3 f-w-500">{{ __('Permis de conduire') }}</h5>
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
                                <p class="mb-0">{{ __("Date d'expiration") }}&nbsp;:
                                    {{ $vehicule->immatriculation }}</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 col-xxl-8">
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
                                                    <img src="{{ Storage::url($image->image_path) }}" class="d-block w-100"
                                                        alt="{{ $image->type }}" />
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
                                    <li class="mb-2">{{ __('Propriétaire') }}&nbsp;:
                                        {{ $vehicule->user->getFullName() }}</li>

                                </ul>

                                <h5 class="mt-4 mb-3 f-w-500">{{ __('TVM') }}</h5>
                                <ul>
                                    <li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicule->brand }} </li>
                                    <li class="mb-2">{{ __('Date délivrance') }}&nbsp;: {{ $vehicule->model }}</li>
                                    <li class="mb-2">{{ __("Date d'expiration") }}&nbsp;:
                                        {{ $vehicule->immatriculation }}</li>
                                </ul>

                                <h5 class="mt-4 mb-3 f-w-500">{{ __('Assurance') }}</h5>
                                <ul>
                                    <li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicule->brand }} </li>
                                    <li class="mb-2">{{ __('Date délivrance') }}&nbsp;: {{ $vehicule->model }}</li>
                                    <li class="mb-2">{{ __("Date d'expiration") }}&nbsp;:
                                        {{ $vehicule->immatriculation }}</li>
                                </ul>

                                <h5 class="mt-4 mb-3 f-w-500">{{ __('Contrôle technique') }}</h5>
                                <ul>
                                    <li class="mb-2">{{ __('Reference') }}&nbsp;: {{ $vehicule->brand }} </li>
                                    <li class="mb-2">{{ __('Date délivrance') }}&nbsp;: {{ $vehicule->model }}</li>
                                    <li class="mb-2">{{ __("Date d'expiration") }}&nbsp;:
                                        {{ $vehicule->immatriculation }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    
                    @if(session('ShowButton') === true)
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-6">
                                <div class="d-grid">
                                    <button type="button" class="btn btn-primary" onclick="validate();"
                                        data-bs-toggle="modal" data-bs-target="#decision-modal">
                                        <i class="ph-duotone ph-circle-wavy-check"></i> &nbsp;{{ __('Valider') }}</button>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-grid">
                                    <button type="button" class="btn btn-outline-secondary" onclick="unValidate();"
                                        data-bs-toggle="modal" data-bs-target="#decision-modal">
                                        <i
                                            class="ph-duotone ph-circle-wavy-warning"></i>&nbsp;{{ __('Invalider') }}</button>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="modal fade modal-animate" id="decision-modal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="title-modal"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h5 id="decision-title"></h5>
                        <p id="decision-text"></p>
                        <div id="decision-group">
                            <div class="form-group">
                                <x-forms.label :content="__('Type de rejet')" for="decision-type" />
                                <select class="form-select" name="type" id="decision-type">
                                    <option value>{{ __('Choisissez un type de décision') }}</option>
                                    @foreach ($types as $type)
                                        <option value="{{ $type->value }}">{{ $type->translated() }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <x-forms.label :content="__('Motif de rejet du compte')" for="decision-motif" />
                                <span class="text-sm text-warning">{{ __("Ce motif sera envoyé à l'utilisateur") }}</span>
                                <textarea name="motif" id="decision-motif" class="form-control" placeholder="{{ __('Motifs') }}">{{ old('motif') }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary"
                            data-bs-dismiss="modal">{{ __('Fermer') }}</button>
                        <button type="submit"
                            class="btn btn-primary shadow-2">{{ __('Appliquer ma décision') }}</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('script')
    <script>
        const validationText = "{!! getSentence("vehicle-validation-confirm-message") !!}";
        const unValidationText = "{!! getSentence("vehicle-unValidation-confirm-message") !!}";

        let decisionInput = document.getElementById('decision');
        let decisionText = document.getElementById('decision-text');
        let decisionTitle = document.getElementById('decision-title');
        let decisionGroup = document.getElementById('decision-group');
        let decisionType = document.getElementById('decision-type');
        let decisionMotif = document.getElementById('decision-motif');
        let TitleModal = document.getElementById('title-modal');

        function validate() {
            decisionInput.value = "1";
            decisionText.innerText = validationText;
            TitleModal.innerText = '{{ __('Validation des pieces de la voiture') }}';
            decisionGroup.style.display = 'none';
            decisionType.selectedIndex = 0;
            decisionMotif.value = null;
        }

        function unValidate() {
            decisionInput.value = "0";
            decisionText.innerText = unValidationText;
            TitleModal.innerText = '{{ __('Rejeter la demande de validation des pieces de la voiture') }}';
            decisionGroup.style.display = 'block';
        }
    </script>
@endsection
