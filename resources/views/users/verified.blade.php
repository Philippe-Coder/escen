@extends('base', [
	'title' => __('Rejets catégoriques'),
	'page_name' => __('Rejets catégoriques'),
	'breadcrumbs' => [
		__('Rejets catégoriques'),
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
                    <th>{{ __('Identité') }}</th>
                    <th>{{ __('Informations') }}</th>
                    <th>{{ __('Motifs') }}</th>
                    {{-- <th></th> --}}
                </tr>
                </thead>
                <tbody>
                @foreach($users as $key => $user)
                    <tr>
                        <td class="text-wrap">{{ ++$key }}</td>
                        <td class="text-wrap">
                            <b>{{__('Nom & prénoms')}}</b>: {{ $user->getFullName() }} <br>
                            <b>{{__('Département')}}</b>: {{ $user->department->name }} <br>
                        </td>
                        <td class="text-wrap">
                            <b>{{ __('Date de soumission') }}</b>: {{ $user->created_at->translatedFormat('d-m-Y H:i') }} <br>
                            <b>{{ __('Date de rejet') }}</b>: {{ $user->validated_at->translatedFormat('d-m-Y H:i') }} <br>
                            <b>{{ __('Par') }}</b>: {{ $user->validator->getFullName() }} <br>
                        </td>
                        <td class="text-wrap">{{ $user->motif }}</td>
                        
                    </tr>
                @endforeach
                </tbody>
                <tfoot>
                <tr>
                    <th>#</th>
                    <th>{{ __('Identité') }}</th>
                    <th>{{ __('Informations') }}</th>
                    <th>{{ __('Motifs') }}</th>
                    {{-- <th></th> --}}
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