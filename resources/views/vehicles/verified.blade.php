@extends('base', [
    'title' => __('Mes validations'),
    'page_name' => __('Mes validations'),
    'breadcrumbs' => [__('Mes validations'), __('Liste')],
])

@section('content')
    <div class="col-12 file-manger-wrapper">
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" tabindex="0">
                <div class="row vehicle-list-card">
                    {{-- @dd($vehicle) --}}
                    @foreach ($vehicle as $vehicule)
                        <vehicle-card class="col-sm-6 col-xl-4" href="#">
                            <div class="card product-card">
                                <div class="card-img-top position-relative">
                                    <a href="{{ route('vehicles.show-verification', $vehicule) }}">
                                        <img src="{{ asset('assets/' . $vehicule->type->getImage()) }}"
                                            alt="{{ $vehicule->brand . ' ' . $vehicule->immatriculation }}"
                                            class="img-prod img-fluid lazyload"
                                            style="width: 100%; height: 280px; object-fit: cover" />
                                    </a>
                                </div>
                                <div class="card-body">
                                    <a href="javascript:void(0);">
                                        <p class="prod-content mb-0 text-muted" style="height: 42px !important;">
                                            <b><i class="ti ti-current-location bold"></i></b>:
                                            {{ $vehicule->brand . ' ' . $vehicule->immatriculation }}
                                        </p>
                                    </a>
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <h6 class="mb-0 text-truncate">
                                            <i class="ti ti-calendar"></i>: <b>
                                                {{ $vehicule->validated_at->translatedFormat('dS F Y') }}
                                            </b>
                                        </h6>
                                        
                                    </div>
                                </div>
                            </div>
                        </vehicle-card>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    @include('partials._dt-scripts')
@endsection

@section('style')
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
