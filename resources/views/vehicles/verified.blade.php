@php use Illuminate\Support\Facades\Storage; @endphp
@php  @endphp
@extends('base', [
    'title' => __('Mes validations'),
    'page_name' => __('Mes validations'),
    'breadcrumbs' => [__('Mes validations'), __('Liste')],
])

@section('content')
	@if($vehicles->isNotEmpty())
		<div class="row">
			@foreach ($vehicles as $vehicle)
				<vehicle-card class="col-sm-6 col-xl-4" href="#">
					<div class="card product-card">
						<div class="card-img-top position-relative">
							<a href="{{ route('vehicles.show-verification', $vehicle) }}">
								<img src="{{ Storage::url($vehicle->getImage()->image_path) }}"
										 alt="{{ $vehicle->brand . ' ' . $vehicle->immatriculation }}"
										 class="img-prod img-fluid lazyload"
										 style="width: 100%; height: 280px; object-fit: cover"/>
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
										 style="display: flex; justify-content: space-around; align-items: center; flex-direction: row !important; flex-wrap: wrap;"
										 onclick="document.location.href = '{{ route('vehicles.show-verification', $vehicle) }}'">
									<a href="{{ route('vehicles.show-verification', $vehicle) }}">
										<div class="btn btn-primary">
											<i class="fas fa-eye text-white"></i>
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
		<x-empty-list/>
	@endif
@endsection

@section('script')
	@include('partials._dt-scripts')
@endsection

@section('style')
	<link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
@endsection
