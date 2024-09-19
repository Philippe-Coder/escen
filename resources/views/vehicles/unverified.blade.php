{{--
@php use Illuminate\Support\Facades\Storage; @endphp
@extends('base', [
    'title' => __('Demandes de confirmation'),
    'page_name' => __('Nouvelles demandes'),
    'breadcrumbs' => [
			[
				'url' => route('vehicles.unverified'),
				'text' => __("Véhicules")
				],
			__('Nouvelles demandes'),
			 __('Liste')
		 ],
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
		<x-empty-list/>
	@endif
@endsection
--}}

@extends('base', [
	'breadcrumbs' => ['Liste'],
])

@section('content')
	<div class="col-12 file-manger-wrapper">
		<div class="row my-2">
			<div class="col">
				<ul class="list-inline ms-auto mb-3">
					<li class="list-inline-item">
						<div class="form-search my-1">
							<i class="ti ti-search"></i>
							<input type="search" class="form-control" placeholder="Search Followers"/>
						</div>
					</li>
					<li class="list-inline-item">
						<select class="form-select my-1">
							<option>All Type</option>
							<option>Documents</option>
							<option>Videos</option>
							<option>Images</option>
						</select>
					</li>
					<li class="list-inline-item">
						<input type="date" class="form-control my-1" id="example-datemax" max="1979-12-31"/>
					</li>
				</ul>
			</div>
			<div class="col-auto">
				<ul class="nav nav-pills nav-files" id="pills-tab" role="tablist">
					<li class="nav-item" role="presentation">
						<button
							class="nav-link active"
							id="pills-home-tab"
							data-bs-toggle="pill"
							data-bs-target="#pills-home"
							role="tab"
							aria-controls="pills-home"
							aria-selected="true"
						>
							<i class="ti ti-layout-grid"></i>
						</button>
					</li>
					<li class="nav-item" role="presentation">
						<button
							class="nav-link"
							id="pills-profile-tab"
							data-bs-toggle="pill"
							data-bs-target="#pills-profile"
							role="tab"
							aria-controls="pills-profile"
							aria-selected="false"
						>
							<i class="ti ti-layout-list"></i>
						</button>
					</li>
				</ul>
			</div>
		</div>

		<div class="tab-content" id="pills-tabContent">
			<div class="tab-pane fade show active" id="pills-home" role="tabpanel" tabindex="0">
				<div class="row">
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-1"/>
										<label class="form-check-label d-block" for="file-check-1"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-doc.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-2"/>
										<label class="form-check-label d-block" for="file-check-2"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-xls.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-3"/>
										<label class="form-check-label d-block" for="file-check-3"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-pdf.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a href="#" class="user-popup" data-bs-toggle="modal" data-bs-target="#assignFile">
										<div class="user-group p-1">
											<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
											<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
											<img src="../assets/images/user/avatar-3.jpg" alt="user-image" class="avtar"/>
										</div>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-4"/>
										<label class="form-check-label d-block" for="file-check-4"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-xls.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-5"/>
										<label class="form-check-label d-block" for="file-check-5"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-rar.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-6"/>
										<label class="form-check-label d-block" for="file-check-6"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-2 text-center">
									<img src="../assets/images/application/img-file-imgview.jpg" alt="img" class="img-fluid rounded"/>
								</div>
								<div class="d-flex align-items-center justify-content-between">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-7"/>
										<label class="form-check-label d-block" for="file-check-7"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-ppt.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-8"/>
										<label class="form-check-label d-block" for="file-check-8"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-ai.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary" id="file-check-9"/>
										<label class="form-check-label d-block" for="file-check-9"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-ppt.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary"
													 id="file-check-10"/>
										<label class="form-check-label d-block" for="file-check-10"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-txt.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary"
													 id="file-check-11"/>
										<label class="form-check-label d-block" for="file-check-11"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-img.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary"
													 id="file-check-12"/>
										<label class="form-check-label d-block" for="file-check-12"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-doc.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary"
													 id="file-check-13"/>
										<label class="form-check-label d-block" for="file-check-13"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-rar.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary"
													 id="file-check-14"/>
										<label class="form-check-label d-block" for="file-check-14"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-doc.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary"
													 id="file-check-15"/>
										<label class="form-check-label d-block" for="file-check-15"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-ppt.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 col-xxl-3">
						<div class="card file-card">
							<div class="card-body">
								<div class="d-flex align-items-center justify-content-between">
									<div class="form-check">
										<input type="radio" name="file-radio" class="form-check-input input-primary"
													 id="file-check-16"/>
										<label class="form-check-label d-block" for="file-check-16"> </label>
									</div>
									<div class="dropdown">
										<a
											class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
											href="#"
											data-bs-toggle="dropdown"
											aria-haspopup="true"
											aria-expanded="false"
										><i class="material-icons-two-tone f-18">more_vert</i></a
										>
										<div class="dropdown-menu dropdown-menu-end">
											<a class="dropdown-item" href="#">Edit</a>
											<a class="dropdown-item" href="#">Delete</a>
										</div>
									</div>
								</div>
								<div class="my-3 text-center">
									<img src="../assets/images/application/img-file-ai.svg" alt="img" class="img-fluid"/>
								</div>
								<div class="d-flex align-items-center justify-content-between mt-4">
									<div>
										<h6 class="mb-0"><span class="text-truncate w-100">Document-final.docx</span></h6>
										<p class="mb-0 text-muted"><small>16 Nov 2022</small></p>
									</div>
									<a
										href="#"
										class="avtar avtar-s btn-light-secondary user-popup"
										data-bs-toggle="modal"
										data-bs-target="#assignFile"
									>
										<svg class="pc-icon">
											<use xlink:href="#custom-user-add"></use>
										</svg>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="tab-pane fade" id="pills-profile" role="tabpanel" tabindex="0">
				<div class="table-responsive card bg-transparent border-0 shadow-none">
					<table class="table table-borderless file-card">
						<tbody>
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="form-check form-check-inline m-0 pc-icon-checkbox">
										<input class="form-check-input" type="checkbox"/>
										<i class="material-icons-two-tone pc-icon-uncheck">check_box_outline_blank</i>
										<i class="material-icons-two-tone text-primary pc-icon-check">check_box</i>
									</div>
								</div>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<img src="../assets/images/application/img-file-doc.svg" alt="user-image" class="wid-35"/>
									<h6 class="mb-0 ms-2 text-truncate">Document-final.docx</h6>
								</div>
							</td>
							<td>16.3 MB</td>
							<td>16 Nov 2022</td>
							<td>
								<div class="user-group p-1">
									<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-3.jpg" alt="user-image" class="avtar"/>
									<span class="avtar avtar-xs bg-light-primary text-primary">+2</span>
								</div>
							</td>
							<td>
								<ul class="list-inline text-end">
									<li class="list-inline-item">
										<div class="form-check form-check-inline my-0 mx-3 pc-icon-checkbox">
											<input class="form-check-input" type="checkbox" checked/>
											<i class="material-icons-two-tone pc-icon-uncheck">star_outline</i>
											<i class="material-icons-two-tone text-warning pc-icon-check">star</i>
										</div>
									</li>
									<li class="list-inline-item">
										<div class="dropdown">
											<a
												class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
												href="#"
												data-bs-toggle="dropdown"
												aria-haspopup="true"
												aria-expanded="false"
											><i class="material-icons-two-tone f-18">more_vert</i></a
											>
											<div class="dropdown-menu dropdown-menu-end">
												<a class="dropdown-item" href="#">Edit</a>
												<a class="dropdown-item" href="#">Delete</a>
											</div>
										</div>
									</li>
								</ul>
							</td>
						</tr>
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="form-check form-check-inline m-0 pc-icon-checkbox">
										<input class="form-check-input" type="checkbox"/>
										<i class="material-icons-two-tone pc-icon-uncheck">check_box_outline_blank</i>
										<i class="material-icons-two-tone text-primary pc-icon-check">check_box</i>
									</div>
								</div>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<img src="../assets/images/application/img-file-xls.svg" alt="user-image" class="wid-35"/>
									<h6 class="mb-0 ms-2 text-truncate">ablepro-design.sketch</h6>
								</div>
							</td>
							<td>16.3 MB</td>
							<td>16 Nov 2022</td>
							<td>
								<div class="user-group p-1">
									<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
								</div>
							</td>
							<td>
								<ul class="list-inline text-end">
									<li class="list-inline-item">
										<div class="form-check form-check-inline my-0 mx-3 pc-icon-checkbox">
											<input class="form-check-input" type="checkbox"/>
											<i class="material-icons-two-tone pc-icon-uncheck">star_outline</i>
											<i class="material-icons-two-tone text-warning pc-icon-check">star</i>
										</div>
									</li>
									<li class="list-inline-item">
										<div class="dropdown">
											<a
												class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
												href="#"
												data-bs-toggle="dropdown"
												aria-haspopup="true"
												aria-expanded="false"
											><i class="material-icons-two-tone f-18">more_vert</i></a
											>
											<div class="dropdown-menu dropdown-menu-end">
												<a class="dropdown-item" href="#">Edit</a>
												<a class="dropdown-item" href="#">Delete</a>
											</div>
										</div>
									</li>
								</ul>
							</td>
						</tr>
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="form-check form-check-inline m-0 pc-icon-checkbox">
										<input class="form-check-input" type="checkbox"/>
										<i class="material-icons-two-tone pc-icon-uncheck">check_box_outline_blank</i>
										<i class="material-icons-two-tone text-primary pc-icon-check">check_box</i>
									</div>
								</div>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<img src="../assets/images/application/img-file-pdf.svg" alt="user-image" class="wid-35"/>
									<h6 class="mb-0 ms-2 text-truncate">Document-final.docx</h6>
								</div>
							</td>
							<td>16.3 MB</td>
							<td>16 Nov 2022</td>
							<td>
								<div class="user-group p-1">
									<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-5.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-3.jpg" alt="user-image" class="avtar"/>
									<span class="avtar avtar-xs bg-light-primary text-primary">+2</span>
								</div>
							</td>
							<td>
								<ul class="list-inline text-end">
									<li class="list-inline-item">
										<div class="form-check form-check-inline my-0 mx-3 pc-icon-checkbox">
											<input class="form-check-input" type="checkbox"/>
											<i class="material-icons-two-tone pc-icon-uncheck">star_outline</i>
											<i class="material-icons-two-tone text-warning pc-icon-check">star</i>
										</div>
									</li>
									<li class="list-inline-item">
										<div class="dropdown">
											<a
												class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
												href="#"
												data-bs-toggle="dropdown"
												aria-haspopup="true"
												aria-expanded="false"
											><i class="material-icons-two-tone f-18">more_vert</i></a
											>
											<div class="dropdown-menu dropdown-menu-end">
												<a class="dropdown-item" href="#">Edit</a>
												<a class="dropdown-item" href="#">Delete</a>
											</div>
										</div>
									</li>
								</ul>
							</td>
						</tr>
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="form-check form-check-inline m-0 pc-icon-checkbox">
										<input class="form-check-input" type="checkbox"/>
										<i class="material-icons-two-tone pc-icon-uncheck">check_box_outline_blank</i>
										<i class="material-icons-two-tone text-primary pc-icon-check">check_box</i>
									</div>
								</div>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<img src="../assets/images/application/img-file-ai.svg" alt="user-image" class="wid-35"/>
									<h6 class="mb-0 ms-2 text-truncate">Document-final.docx</h6>
								</div>
							</td>
							<td>16.3 MB</td>
							<td>16 Nov 2022</td>
							<td>
								<div class="user-group p-1">
									<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-3.jpg" alt="user-image" class="avtar"/>
									<span class="avtar avtar-xs bg-light-primary text-primary">+2</span>
								</div>
							</td>
							<td>
								<ul class="list-inline text-end">
									<li class="list-inline-item">
										<div class="form-check form-check-inline my-0 mx-3 pc-icon-checkbox">
											<input class="form-check-input" type="checkbox" checked/>
											<i class="material-icons-two-tone pc-icon-uncheck">star_outline</i>
											<i class="material-icons-two-tone text-warning pc-icon-check">star</i>
										</div>
									</li>
									<li class="list-inline-item">
										<div class="dropdown">
											<a
												class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
												href="#"
												data-bs-toggle="dropdown"
												aria-haspopup="true"
												aria-expanded="false"
											><i class="material-icons-two-tone f-18">more_vert</i></a
											>
											<div class="dropdown-menu dropdown-menu-end">
												<a class="dropdown-item" href="#">Edit</a>
												<a class="dropdown-item" href="#">Delete</a>
											</div>
										</div>
									</li>
								</ul>
							</td>
						</tr>
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="form-check form-check-inline m-0 pc-icon-checkbox">
										<input class="form-check-input" type="checkbox"/>
										<i class="material-icons-two-tone pc-icon-uncheck">check_box_outline_blank</i>
										<i class="material-icons-two-tone text-primary pc-icon-check">check_box</i>
									</div>
								</div>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<img src="../assets/images/application/img-file-img.svg" alt="user-image" class="wid-35"/>
									<h6 class="mb-0 ms-2 text-truncate">ablepro-design.sketch</h6>
								</div>
							</td>
							<td>16.3 MB</td>
							<td>16 Nov 2022</td>
							<td>
								<div class="user-group p-1">
									<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
								</div>
							</td>
							<td>
								<ul class="list-inline text-end">
									<li class="list-inline-item">
										<div class="form-check form-check-inline my-0 mx-3 pc-icon-checkbox">
											<input class="form-check-input" type="checkbox"/>
											<i class="material-icons-two-tone pc-icon-uncheck">star_outline</i>
											<i class="material-icons-two-tone text-warning pc-icon-check">star</i>
										</div>
									</li>
									<li class="list-inline-item">
										<div class="dropdown">
											<a
												class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
												href="#"
												data-bs-toggle="dropdown"
												aria-haspopup="true"
												aria-expanded="false"
											><i class="material-icons-two-tone f-18">more_vert</i></a
											>
											<div class="dropdown-menu dropdown-menu-end">
												<a class="dropdown-item" href="#">Edit</a>
												<a class="dropdown-item" href="#">Delete</a>
											</div>
										</div>
									</li>
								</ul>
							</td>
						</tr>
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="form-check form-check-inline m-0 pc-icon-checkbox">
										<input class="form-check-input" type="checkbox"/>
										<i class="material-icons-two-tone pc-icon-uncheck">check_box_outline_blank</i>
										<i class="material-icons-two-tone text-primary pc-icon-check">check_box</i>
									</div>
								</div>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<img src="../assets/images/application/img-file-ppt.svg" alt="user-image" class="wid-35"/>
									<h6 class="mb-0 ms-2 text-truncate">Document-final.docx</h6>
								</div>
							</td>
							<td>16.3 MB</td>
							<td>16 Nov 2022</td>
							<td>
								<div class="user-group p-1">
									<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-5.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-3.jpg" alt="user-image" class="avtar"/>
									<span class="avtar avtar-xs bg-light-primary text-primary">+2</span>
								</div>
							</td>
							<td>
								<ul class="list-inline text-end">
									<li class="list-inline-item">
										<div class="form-check form-check-inline my-0 mx-3 pc-icon-checkbox">
											<input class="form-check-input" type="checkbox"/>
											<i class="material-icons-two-tone pc-icon-uncheck">star_outline</i>
											<i class="material-icons-two-tone text-warning pc-icon-check">star</i>
										</div>
									</li>
									<li class="list-inline-item">
										<div class="dropdown">
											<a
												class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
												href="#"
												data-bs-toggle="dropdown"
												aria-haspopup="true"
												aria-expanded="false"
											><i class="material-icons-two-tone f-18">more_vert</i></a
											>
											<div class="dropdown-menu dropdown-menu-end">
												<a class="dropdown-item" href="#">Edit</a>
												<a class="dropdown-item" href="#">Delete</a>
											</div>
										</div>
									</li>
								</ul>
							</td>
						</tr>
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="form-check form-check-inline m-0 pc-icon-checkbox">
										<input class="form-check-input" type="checkbox"/>
										<i class="material-icons-two-tone pc-icon-uncheck">check_box_outline_blank</i>
										<i class="material-icons-two-tone text-primary pc-icon-check">check_box</i>
									</div>
								</div>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<img src="../assets/images/application/img-file-txt.svg" alt="user-image" class="wid-35"/>
									<h6 class="mb-0 ms-2 text-truncate">ablepro-design.sketch</h6>
								</div>
							</td>
							<td>16.3 MB</td>
							<td>16 Nov 2022</td>
							<td>
								<div class="user-group p-1">
									<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
								</div>
							</td>
							<td>
								<ul class="list-inline text-end">
									<li class="list-inline-item">
										<div class="form-check form-check-inline my-0 mx-3 pc-icon-checkbox">
											<input class="form-check-input" type="checkbox"/>
											<i class="material-icons-two-tone pc-icon-uncheck">star_outline</i>
											<i class="material-icons-two-tone text-warning pc-icon-check">star</i>
										</div>
									</li>
									<li class="list-inline-item">
										<div class="dropdown">
											<a
												class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
												href="#"
												data-bs-toggle="dropdown"
												aria-haspopup="true"
												aria-expanded="false"
											><i class="material-icons-two-tone f-18">more_vert</i></a
											>
											<div class="dropdown-menu dropdown-menu-end">
												<a class="dropdown-item" href="#">Edit</a>
												<a class="dropdown-item" href="#">Delete</a>
											</div>
										</div>
									</li>
								</ul>
							</td>
						</tr>
						<tr>
							<td>
								<div class="d-flex align-items-center">
									<div class="form-check form-check-inline m-0 pc-icon-checkbox">
										<input class="form-check-input" type="checkbox"/>
										<i class="material-icons-two-tone pc-icon-uncheck">check_box_outline_blank</i>
										<i class="material-icons-two-tone text-primary pc-icon-check">check_box</i>
									</div>
								</div>
							</td>
							<td>
								<div class="d-flex align-items-center">
									<img src="../assets/images/application/img-file-rar.svg" alt="user-image" class="wid-35"/>
									<h6 class="mb-0 ms-2 text-truncate">Document-final.docx</h6>
								</div>
							</td>
							<td>16.3 MB</td>
							<td>16 Nov 2022</td>
							<td>
								<div class="user-group p-1">
									<img src="../assets/images/user/avatar-1.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-2.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-5.jpg" alt="user-image" class="avtar"/>
									<img src="../assets/images/user/avatar-3.jpg" alt="user-image" class="avtar"/>
									<span class="avtar avtar-xs bg-light-primary text-primary">+2</span>
								</div>
							</td>
							<td>
								<ul class="list-inline text-end">
									<li class="list-inline-item">
										<div class="form-check form-check-inline my-0 mx-3 pc-icon-checkbox">
											<input class="form-check-input" type="checkbox"/>
											<i class="material-icons-two-tone pc-icon-uncheck">star_outline</i>
											<i class="material-icons-two-tone text-warning pc-icon-check">star</i>
										</div>
									</li>
									<li class="list-inline-item">
										<div class="dropdown">
											<a
												class="avtar avtar-xs btn-link-secondary dropdown-toggle arrow-none"
												href="#"
												data-bs-toggle="dropdown"
												aria-haspopup="true"
												aria-expanded="false"
											><i class="material-icons-two-tone f-18">more_vert</i></a
											>
											<div class="dropdown-menu dropdown-menu-end">
												<a class="dropdown-item" href="#">Edit</a>
												<a class="dropdown-item" href="#">Delete</a>
											</div>
										</div>
									</li>
								</ul>
							</td>
						</tr>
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
		(function () {
			const pc_uppy_3 = new Uppy.Uppy({debug: true, autoProceed: true})
			pc_uppy_3
				.use(DragDrop, {target: '.pc-uppy-3 .for-DragDrop'})
				.use(Tus, {endpoint: 'https://tusd.tusdemo.net/files/'})
				.use(ProgressBar, {target: '.pc-uppy-3 .for-ProgressBar', hideAfterFinish: false})
				.on('upload-success', onUploadSuccess('.pc-uppy-3 .uploaded-files ol'))
		})();
		const offcanvasFileDesc = new bootstrap.Offcanvas('#offcanvasFileDesc');
		var FileDescAction = document.querySelectorAll('.file-card .form-check-label, .file-card td:nth-child(2)');
		for (var i = 0; i < FileDescAction.length; i++) {
			FileDescAction[i].addEventListener('click', function (event) {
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
	</script>
@endsection

@section('style')
	<link rel="stylesheet" href="../assets/css/plugins/uppy.min.css"/>
@endsection
