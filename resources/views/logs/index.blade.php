@extends('base', [
    'title' => __('Journaux'),
    'page_name' => __('Journaux'),
    'breadcrumbs' => [__('Journaux')],
])

@section('content')
  <div class="card">
    <form method="get" action="{{ route('logs.index') }}">
      <div class="card-body p-3">
        <div class="d-sm-flex align-items-center row">

          <div class="form-group col-12 col-md-6 mt-3">
            <x-forms.label for="user_id" :content="__('Utilisateur')" :required="0"/>
            <select class="form-select" name="user_id" data-trigger id="user_id">
              <option value="all" selected>@lang('Tous')</option>
              @foreach ($admins as $admin)
                <option value="{{ $admin->id }}" @selected($user_id == $admin->id)>{{ $admin->getFullName() }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group col-12 col-md-6 mt-3">
            <x-forms.label for="types-select" :content="__('Action')" :required="0"/>
            <select class="form-select" name="action" id="scopes-select">
              <option value="all" selected>@lang('Toutes les actions')</option>
              @foreach ($types as $type)
                <option value="{{ $type }}" @selected($action == $type)>{{ $type }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group col-12 col-md-4">
            <x-forms.label :content="__('Du')" for="start" :required="0"/>
            <div class="input-group">
              <div class="input-group-text">
                <i class="ph-duotone ph-calendar-x" onclick="document.getElementById('start').value = null;"></i>
              </div>
              <input type="date" class="form-control" id="start" name="start"
                value="{{ old('start', $start ?? '') }}">
            </div>
          </div>

          <div class="form-group col-12 col-md-4">
            <x-forms.label :content="__('Au')" for="end" :required="0"/>
            <div class="input-group">
              <div class="input-group-text">
                <i class="ph-duotone ph-calendar-x" onclick="document.getElementById('end').value = null;"></i>
              </div>
              <input type="date" class="form-control" id="end" name="end"
                value="{{ old('end', $end ?? '') }}">
            </div>
          </div>

          <div class="form-group col-12 col-md-4">
            <x-forms.label :content="__('Nombre de lignes')" for="per_page" :required="0"/>
            <select class="form-select" name="per_page" id="per_page">
              <option value="10" @selected($per_page == 10)>10</option>
              <option value="20" @selected($per_page == 20)>20</option>
              <option value="50" @selected($per_page == 50)>50</option>
              <option value="100" @selected($per_page == 100)>100</option>
            </select>
          </div>
        </div>
      </div>
      <div class="card-footer text-end">
        <button class="btn btn-secondary" type="reset">@lang('Réinitialiser')</button>
        <button type="submit" class="btn btn-primary">@lang('Filtrer')</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="dt-responsive">
        <table id="data-table" class="table table-bordered table-hover dt-responsive nowrap">
          <thead>
            <tr>
							<th hidden=""></th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Utilisateur') }}</th>
              <th>{{ __('Action') }}</th>
              <th>{{ __('Description') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($logs as $key => $log)
              <tr class="{{ $log->action->color() }}">
							<td hidden="">{{ ++$key }}</td>
                <td class="text-wrap">{{ formatDatetimeBasedOnLocale($log->date) }}</td>
                <td class="text-wrap">{{ $log->admin->getFullName() }}</td>
                <td>{{ $log->action->translated() }} </td>
                <td class="">{{ __($log->description, ['data' => $log->details ?? '']) }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
							<th hidden=""></th>
              <th>{{ __('Date') }}</th>
              <th>{{ __('Utilisateur') }}</th>
              <th>{{ __('Action') }}</th>
              <th>{{ __('Description') }}</th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>

    <div class="card-footer">
      {{ $logs->links() }}
    </div>
  </div>
@endsection

@section('script')
  @include('partials._dt-scripts')
@endsection

@section('style')
  <link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/plugins/responsive.bootstrap5.min.css') }}">
@endsection
