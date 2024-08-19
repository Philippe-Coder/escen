@extends('base', [
    'title' => __('Demandes de confirmation'),
    'page_name' => __('Demandes de confirmation'),
    'breadcrumbs' => [__('Demandes de confirmation'), __('Liste')],
])

@section('content')
    <div class="col-12 file-manger-wrapper">
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" tabindex="0">
                <div class="row doc-list-card">
                    @foreach ($blogs as $blog)
                        <doc-card class="col-sm-6 col-xl-4" href="#">
                            <div class="card product-card">
                                <div class="card-img-top position-relative">
                                    <a href="{{ route('admin.blog.show', $blog) }}">
                                        <img src="{{ Storage::url($blog->images()->first()->url ?? '') }}"
                                            alt="{{ $blog->titre }}" class="img-prod img-fluid lazyload"
                                            style="width: 100%; height: 259px; object-fit: cover" />
                                        <div class="overlay">
                                            <h5 class="blog-title">{{ $blog->titre }}</h5>
                                        </div>
                                    </a>
                                </div>
                                <div class="card-body">
                                    <a href="javascript:void(0);">
                                        <p class="prod-content mb-0 text-muted" style="height: 42px !important;">
                                            <b><i class="ti ti-current-location bold"></i></b>: {{ $blog->lieu }}
                                        </p>
                                    </a>
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <h6 class="mb-0 text-truncate">
                                            <i class="ti ti-calendar"></i>: <b>
                                                {{ $blog->date_intervention_debut->translatedFormat('d F Y') }} -
                                                {{ $blog->date_intervention_fin->translatedFormat('d F Y') }}
                                            </b>
                                        </h6>
                                        <div class="btn-prod-cart card-body position-absolute end-0 bottom-0"
                                            style="display: flex; justify-content: space-around; align-items: center; flex-direction: row !important; flex-wrap: wrap;">
                                            <div class="btn btn-success">
                                                <a onclick="published('blogs', '{{ $blog->slug }}')">
                                                    <i id="show-{{ $blog->slug }}"
                                                        class="fas fa-lock{{ $blog->show == 0 ? '' : '-open' }} text-white"></i>
                                                </a>
                                            </div>
                                            <div class="btn btn-primary">
                                                <a href="{{ route('admin.blog.edit', $blog) }}">
                                                    <i class="fas fa-edit text-white"></i>
                                                </a>
                                            </div>
                                            <div class="btn btn-danger">
                                                <a href="#"
                                                    onclick="showDeleteModal('{{ route('admin.blog.delete', $blog) }}');">
                                                    <i class="ti ti-trash f-24 text-white"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </doc-card>
                    @endforeach
                </div>
                {{ $blogs->links() }}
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
