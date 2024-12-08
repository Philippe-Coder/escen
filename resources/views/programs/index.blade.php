@extends('base', [
	'title' => __('Liste des programmes'),
	'page_name' => __('Liste des programmes'),
	'breadcrumbs' => [
		__('Programmes'),
		__('Liste')
	]
])

@section('content')
  <div class="card">
		@can('create', App\Models\Program::class)
    <div class="card-header text-end">
      <a href="{{ route('programs.create') }}" class="btn btn-primary">
        {{ __('Ajouter un programme') }}
      </a>
    </div>
		@endcan
    <div class="card-body">
      <div class="dt-responsive">
        <table id="data-table" class="table table-striped table-bordered nowrap">
          <thead>
          <tr>
            <th>#</th>
            <th>{{ __('Nom') }}</th>
            <th>{{ __('Thème') }}</th>
            <th>{{ __('Type') }}</th>
            <th>{{ __('Activités') }}</th>
            <th></th>
          </tr>
          </thead>
          <tbody>
          @foreach($programs as $key => $program)
            <tr>
              <td class="text-wrap">{{ ++$key }}</td>
              <td class="text-wrap">{{ $program->name }}</td>
              <td class="text-wrap">{{ $program->theme }}</td>
              <td>{{ $program->type->value }}</td>
              <td>{{$program->activities_count . ' '. __('Activités') }}</td>
              <td class="text-center">

								<span id="btnGroupDrop1" type="button" class=""
                      data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									<i class="ph-duotone ph-dots-three-outline"></i>
								</span>
                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                  <x-show-dropdown-item route="{{ route('programs.show', $program) }}"/>
                  <x-edit-dropdown-item route="{{ route('programs.edit', $program) }}"/>
                  <x-delete-dropdown-item
                      onclick="showDeleteModal('{{ route('programs.destroy', $program) }}')"/>
                </div>
              </td>
            </tr>
          @endforeach
          </tbody>
          <tfoot>
          <tr>
            <th>{{ __('#') }}</th>
            <th>{{ __('Nom') }}</th>
            <th>{{ __('Thème') }}</th>
            <th>{{ __('Type') }}</th>
            <th>{{ __('Activités') }}</th>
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
