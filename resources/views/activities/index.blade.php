@php use Illuminate\Support\Str; @endphp
@extends('base', [
    'title' => __('Liste des activités'),
    'page_name' => __('Liste des activités'),
    'breadcrumbs' => [__('Activités'), __('Liste')],
])

@section('content')
    @include('activities._search')

    <div class="card">
        <div class="card-header text-end">
            <a href="{{ route('activities.create') }}" class="btn btn-primary">
                {{ __('Ajouter une activité') }}
            </a>
        </div>
        <div class="card-body">
            <div class="dt-responsive">
                <table id="data-table" class="table table-striped table-bordered nowrap">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Nom') }}</th>
                            <th>{{ __('Date et Lieu') }}</th>
                            <th>{{ __('Description') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $key => $activity)
                            <tr>
                                <td class="text-wrap">{{ ++$key }}</td>
                                <td class="text-wrap">
                                    <b>{{ __('Nom') }}</b>: {{ $activity->name }} <br>
                                    <b>{{ __('Programme') }}</b>: {{ $activity->program->name }}
                                </td>
                                <td class="text-wrap col-auto">
                                    <b>{{ __('Lieu') }}</b>: {{ $activity->location->name }} <br>
                                    <b>{{ __('Date') }}</b>: {{ formatDatetimeBasedOnLocale($activity->date) }}
                                </td>
                                <td class="text-wrap">{{ Str::limit($activity->content, 75) }}</td>
                                <td class="text-center">
                                    <span id="btnGroupDrop1" type="button" data-bs-toggle="dropdown" aria-haspopup="true"
                                        aria-expanded="false">
                                        <i class="ph-duotone ph-dots-three-outline"></i>
                                    </span>
                                    <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                        <x-show-dropdown-item route="{{ route('activities.show', $activity) }}" />
                                        <x-edit-dropdown-item route="{{ route('activities.edit', $activity) }}" />
                                        <x-delete-dropdown-item
                                            onclick="showDeleteModal('{{ route('activities.destroy', $activity) }}')" />
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>{{ __('Nom') }}</th>
                            <th>{{ __('Lieu') }}</th>
                            <th>{{ __('Description') }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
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
