@extends('base', [
	'title' => __('Liste des utilisateurs'),
	'page_name' => __('Liste des utilisateurs'),
	'breadcrumbs' => [
		__('Utilisateurs'),
		__('Liste')
	]
])


@section('content')
<div class="card">
	<div class="card-body">
        <div class="dt-responsive">
            <table id="data-table" class="table table-striped table-bordered nowrap">
                <thead>
            <tr>
                <th>#</th>
                <th>{{ __('Nom & prénom') }}</th>
				<th>{{ __('Département') }}</th>
                <th>{{__('Date de validation')}}</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $key => $user)
                <tr>
                    <td>{{ ++$key }}</td>
                    <td>{{ $user->getFullName() }}</td>
                    <td>{{ $user->department?->name ?? __('Non assigné') }}</td>
                    <td>{{ $user->validated_at->format(' j F Y ')}}</td>
                    <td class="text-center">
                        <span id="btnGroupDrop1" type="button" class=""
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ph-duotone ph-dots-three-outline"></i>
                        </span>
                        <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                            <x-show-dropdown-item route="{{ route('users.show', $user) }}"/>
                        </div>
                    </td>
                </tr>

            @endforeach
            </table>
        </tbody>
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