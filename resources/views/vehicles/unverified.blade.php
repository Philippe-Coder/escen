@php use Illuminate\Support\Facades\Storage; use Carbon\Carbon; use App\Enums\TypeVehicleEnum; @endphp
@extends('base', [
    'title' => __('Demandes de confirmation'),
    'page_name' => __('Nouvelles demandes'),
    'breadcrumbs' => [
        [
            'url' => route('vehicles.unverified'),
            'text' => __('Véhicules'),
        ],
        __('Nouvelles demandes'),
        __('Liste'),
    ],
])

@section('content')
    <div class="col-12 file-manger-wrapper">
        <div class="row my-2">
                <div class="col">
                    <form method="POST" action="{{ route('vehicles.search') }}">
                        @csrf
                        <ul class="list-inline ms-auto mb-3">
                            <li class="list-inline-item">
                                <div class="form-search my-1">
                                    <i class="ti ti-search"></i>
                                    <input type="search" class="form-control" placeholder="Rechercher un véhicule" id="searchInput" name="search" value=""/>
                                </div>
                            </li>
                            <li class="list-inline-item">
                                <select class="form-select my-1" name="type" id="type" onchange="this.form.submit()">
                                    <option value="all" selected>{{ __('Tous les types') }}</option>
                                    @foreach(TypeVehicleEnum::cases() as $case)
                                        <option value="{{ $case->value }}" {{ request('type') == $case->value? 'selected' : '' }}>
                                            {{ $case->translated() }}
                                        </option>
                                    @endforeach
                                </select>
                            </li>
                            <li class="list-inline-item">
                                <input type="date" class="form-control my-1" id="example-datemax" max="1979-12-31" />
                            </li>
                        </ul>
                    </form>
                    
                </div>
            </form>
            @csrf
            <div class="col-auto">
                <ul class="nav nav-pills nav-files" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">
                            <i class="ti ti-layout-grid"></i>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-profile" role="tab" aria-controls="pills-profile"
                            aria-selected="false">
                            <i class="ti ti-layout-list"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" tabindex="0">
                @if ($vehicles->isNotEmpty())
                    <div class="row">
                        @foreach ($vehicles as $vehicle)
                            <vehicle-card class="col-sm-6 col-xl-4" href="#">
                                <div class="card product-card">
                                    <div class="card-img-top position-relative">
                                        <a href="{{ route('vehicles.show-verification', $vehicle) }}">
                                            <img src="{{ Storage::url($vehicle->getImage()->image_path) }}"
                                                alt="{{ $vehicle->brand . ' ' . $vehicle->immatriculation }}"
                                                class="img-prod img-fluid lazyload"
                                                style="width: 100%; height: 280px; object-fit: cover" />
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <a href="javascript:void(0);">
                                            <p class="prod-content mb-0 text-muted" style="height: 42px !important;">
                                                <b><i class="ti ti-current-location bold"></i></b>:
                                                {{ $vehicle->brand . ' ' . $vehicle->immatriculation }}
                                            </p>
                                        </a>
                                        <div class="d-flex align-items-center justify-content-between mt-2">
                                            <h6 class="mb-0 text-truncate">
                                                <i class="ti ti-calendar"></i>: <b>
                                                    {{ $vehicle->created_at->translatedFormat('d F Y') }}
                                                </b>
                                            </h6>
                                            <div class="btn-prod-cart card-body position-absolute end-0 bottom-0"
                                                style="display: flex; justify-content: space-around; align-items: center; flex-direction: row !important; flex-wrap: wrap;">
                                                <a href="{{ route('vehicles.show-verification', $vehicle) }}">
                                                    <div class="btn btn-primary">
                                                        <i class="fas fa-check-circle text-white"></i>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </vehicle-card>
                        @endforeach
                        {{ $vehicles->links() }}
                    </div>
                @else
                    <x-empty-list />
                @endif
            </div>
            <div class="tab-pane fade" id="pills-profile" role="tabpanel" tabindex="0">
                <div class="table-responsive card bg-transparent border-0 shadow-none">
                    <table class="table table-borderless file-card">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('Vehicule')}}</th>
                                <th>{{ __('Information sur utilisateur') }}</th>
                                <th>{{ __('Taxe sur Véhicule Motorisé') }}</th>
                                <th>{{ __('Visite technique') }}</th>
                                <th>{{ __('Assurance') }}</th>
                                <th>{{ __('Carte grise') }}</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($vehicles as $key => $vehicle)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>
                                        <b>{{ __('Type') }}</b>: {{ $vehicle->type->translated() }}<br>
                                        <b>{{ __('Marque & Model') }}</b>: {{ $vehicle->brand }}, {{ $vehicle->model }} <br>
                                        <b>{{ __('Immatriculation') }}</b>: {{ $vehicle->immatriculation }}<br> 
                                        <b>{{ __('Couleur') }}</b>: {{ $vehicle->color }}
                                    </td>
                                    <td>
                                        <b>{{ __('Nom & prénoms') }}</b>: {{ $vehicle->user->getFullName() }} <br>
                                        <b>{{ __('Téléphone') }}</b>: {{ $vehicle->user->phone }} <br>
                                        <b>{{ __('Email') }}</b>: {{ $vehicle->user->email }} <br>
                                    </td>
                                    <td>
                                        <b>{{ __('Reference') }}</b>: {{ $vehicle->tvm->reference }} <br>
                                        <b>{{ __('Année de validité') }}</b>: {{ $vehicle->tvm->expiration_date->year }}
                                        <br>
                                        <b class="">{{ __('Jours restants') }} &nbsp;:
                                        {{ ($diff = now()->diffInDays(Carbon::create(today()->year, 12,31))) > 0 ? $diff : '-' }}
                                        </b>
                                    </td>
                                    <td>
                                        <b>{{ __('Reference') }}</b>: {{ $vehicle->visiteTechnique->reference }} <br>
                                        <b>{{ __('Date délivrance') }}</b>:
                                        {{ formatDateBasedOnLocale($vehicle->visiteTechnique->issue_date) }}<br>
                                        <b>{{ __('Date d\'expiration') }}</b>:
                                        {{ formatDateBasedOnLocale($vehicle->visiteTechnique->expiration_date) }} <br>

                                        <b class="mb-2 {{ $vehicle->getVisiteTechniqueColor()}}">
										{{ __('Jours restants') }}&nbsp;:
										{{ ($diff = now()->diffInDays($vehicle->visiteTechnique->expiration_date)) > 1 ? $diff : __("Expirée") }}
									    </b>
                                    </td>
                                    <td>
                                        <b>{{ __('Reference') }}</b>: {{ $vehicle->assurance->reference }} <br>
                                        <b>{{ __('Date délivrance') }}</b>:
                                        {{ formatDateBasedOnLocale($vehicle->assurance->issue_date) }} <br>
                                        <b>{{ __('Date d\'expiration') }}</b>:
                                        {{ formatDateBasedOnLocale($vehicle->assurance->expiration_date) }} <br>
                                        <b class="mb-2 {{$vehicle->getAssuranceColor()}}">{{ __('Jours restants') }}&nbsp;:
                                        {{ ($diff = now()->diffInDays($vehicle->assurance->expiration_date)) >= 1 ? $diff : __('Expirée') }}
                                        </b>
                                    </td>
                                    <td>
                                        <b>{{ __('Reference') }}</b>&nbsp;:
                                        {{ $vehicle->carteGrise->reference }}<br>
                                    </td>
                                    <td>
                                        <x-blank-link :route="route('vehicles.show-verification', $vehicle)" class="ph-duotone ph-arrow-square-out f-18" />
                                    </td>
                                </tr>
                            @empty
                                <x-empty-list />
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="../assets/js/plugins/popper.min.js"></script>
    <script src="../assets/js/plugins/simplebar.min.js"></script>
    <script src="../assets/js/plugins/bootstrap.min.js"></script>
    <script src="../assets/js/fonts/custom-font.js"></script>
    <script src="../assets/js/pcoded.js"></script>
    <script src="../assets/js/plugins/feather.min.js"></script>


    <script src="../assets/js/plugins/uppy.min.js"></script>
    <script>
        const Tus = Uppy.Tus;
        const DragDrop = Uppy.DragDrop;
        const ProgressBar = Uppy.ProgressBar;

        const onUploadSuccess = (elForUploadedFiles) => (file, response) => {
            const url = response.uploadURL;
            const fileName = file.name;

            const li = document.createElement('li');
            const a = document.createElement('a');
            a.href = url;
            a.target = '_blank';
            a.appendChild(document.createTextNode(fileName));
            li.appendChild(a);

            document.querySelector(elForUploadedFiles).appendChild(li);
        };
        (function() {
            const pc_uppy_3 = new Uppy.Uppy({
                debug: true,
                autoProceed: true
            })
            pc_uppy_3
                .use(DragDrop, {
                    target: '.pc-uppy-3 .for-DragDrop'
                })
                .use(Tus, {
                    endpoint: 'https://tusd.tusdemo.net/files/'
                })
                .use(ProgressBar, {
                    target: '.pc-uppy-3 .for-ProgressBar',
                    hideAfterFinish: false
                })
                .on('upload-success', onUploadSuccess('.pc-uppy-3 .uploaded-files ol'))
        })();
        const offcanvasFileDesc = new bootstrap.Offcanvas('#offcanvasFileDesc');
        var FileDescAction = document.querySelectorAll('.file-card .form-check-label, .file-card td:nth-child(2)');
        for (var i = 0; i < FileDescAction.length; i++) {
            FileDescAction[i].addEventListener('click', function(event) {
                var targetElement = event.target;
                if (targetElement.tagName == 'LABEL') {
                    // if (targetElement.parentNode.children[0].checked == true) {
                    offcanvasFileDesc.show();
                    // }
                } else {
                    offcanvasFileDesc.show();
                }
            });
        }



        document.getElementById('searchInput').addEventListener('input', function() {
            const searchValue = this.value.trim();
            if (searchValue.length > 0) {
                searchVehicles(searchValue);
            } else {
                clearVehicleList(); // Si le champ est vide, effacez la liste
            }
        });
        
        function searchVehicles(searchValue) {
            const form = document.getElementById('searchForm');
            const formData = new FormData(form);
            formData.set('search', searchValue); // Mettre à jour la valeur de recherche
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            console.log('ccc');
            .then(response => response.json())
            .then(data => {
                updateVehicleList(data.vehicles);
            })
            .catch(error => console.error('Erreur:', error));
        }
        
        function updateVehicleList(vehicles) {
            const container = document.getElementById('vehicleList');
            container.innerHTML = ''; // Réinitialiser la liste
        
            if (vehicles.length > 0) {
                vehicles.forEach(vehicle => {
                    const card = `
                        <div class="col-sm-6 col-xl-4">
                            <div class="card product-card">
                                <div class="card-img-top position-relative">
                                    <a href="/vehicles/${vehicle.id}/verification">
                                        <img src="${vehicle.image}" alt="${vehicle.brand} ${vehicle.immatriculation}" class="img-prod img-fluid lazyload" style="width: 100%; height: 280px; object-fit: cover" />
                                    </a>
                                </div>
                                <div class="card-body">
                                    <p class="prod-content mb-0 text-muted">
                                        <b><i class="ti ti-current-location bold"></i></b>:
                                        ${vehicle.brand} ${vehicle.immatriculation}
                                    </p>
                                    <h6 class="mb-0 text-truncate">
                                        <i class="ti ti-calendar"></i>: <b>${new Date(vehicle.created_at).toLocaleDateString()}</b>
                                    </h6>
                                </div>
                            </div>
                        </div>
                    `;
                    container.insertAdjacentHTML('beforeend', card);
                });
            } else {
                container.innerHTML = '<p>Aucun véhicule trouvé.</p>';
            }
        }
        
        function clearVehicleList() {
            const container = document.getElementById('vehicleList');
            container.innerHTML = ''; // Effacez la liste des véhicules
        }
        
        
    </script>
@endsection

@section('style')
    <link rel="stylesheet" href="../assets/css/plugins/uppy.min.css" />
@endsection
