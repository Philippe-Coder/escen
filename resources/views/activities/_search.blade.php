<div class="card">
    <div class="card-body p-3">
        <form action="{{ route('activities.search') }}" method="POST">
            @csrf
            <div class="d-sm-flex align-items-center">
                <ul class="list-inline me-auto my-1">
                    <li class="list-inline-item">
                        <div class="form-search">
                            <i class="ph-duotone ph-calendar"></i>
                            <input type="datetime-local" class="form-control" name="start" value="{{old('start', $start)}}" />
                        </div>
                    </li>
                    <li class="list-inline-item">
                        <div class="form-search">
                            <i class="ph-duotone ph-calendar"></i>
                            <input type="datetime-local" class="form-control" name="end" value="{{old('end',$end)}}" />
                        </div>
                    </li>
                    <li class="list-inline-item">
                        <select class="form-select" name="direction">
                            <option value="asc">@lang('Ordre croissant')</option>
                            <option value="desc">@lang('Ordre décroissant')</option>
                        </select>
                    </li>
                </ul>
                <ul class="list-inline ms-auto my-1">

                    <li class="list-inline-item align-bottom">
                        {{--  <a href="#" class="d-inline-flex d-xxl-none btn btn-link-secondary align-items-center"
                            data-bs-toggle="offcanvas" data-bs-target="#offcanvas_mail_filter">
                            <i class="ti ti-filter f-16"></i> Filter
                        </a>  --}}
                        <button href="#" class="d-none d-xxl-inline-flex btn btn-link-secondary align-items-center"
                            >
                            <i class="ti ti-filter f-16"></i> Filter
                        </button>
                    </li>
                </ul>
            </div>
        </form>
    </div>
</div>