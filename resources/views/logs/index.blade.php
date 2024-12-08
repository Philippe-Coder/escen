@extends('base', [
    'title' => __('Journaux'),
    'page_name' => __('Journaux'),
    'breadcrumbs' => [__('Journaux')],
])

@section('content')
  <div class="card">
    <form>
      <div class="card-body p-3">
        <div class="d-sm-flex align-items-center row">

          <div class="form-group col-12 col-md-6 mt-3">
            <x-forms.label for="types-select" :content="__('Utilisateur')" />
            <select class="form-select" name="admin" data-trigger id="admins-select">
              @foreach ($admins as $admin)
                <option value="{{ $admin->id }}">{{ $admin->getFullName() }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group col-12 col-md-6 mt-3">
            <x-forms.label for="types-select" :content="__('Action')" />
            <select class="form-select" name="action" id="scopes-select">
              <option value="all">@lang('Toutes les actions')</option>
              @foreach ($types as $type)
                <option value="{{ $type }}">{{ $type }}</option>
              @endforeach
            </select>
          </div>

          <div class="form-group col-12 col-md-6">
            <x-forms.label :content="__('Du')" for="start" />
            <div class="input-group">
              <div class="input-group-text">
                <i class="ph-duotone ph-calendar-x" onclick="document.getElementById('start').value = null;"></i>
              </div>
              <input type="date" class="form-control" id="start" name="start"
                value="{{ old('start', $start ?? '') }}">
            </div>
          </div>

          <div class="form-group col-12 col-md-6">
            <x-forms.label :content="__('Au')" for="end" />
            <div class="input-group">
              <div class="input-group-text">
                <i class="ph-duotone ph-calendar-x" onclick="document.getElementById('end').value = null;"></i>
              </div>
              <input type="date" class="form-control" id="end" name="end"
                value="{{ old('end', $end ?? '') }}">
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer text-end">
        <button class="btn btn-secondary" type="reset">@lang('Réinitialiser')</button>
        <button type="button" class="btn btn-primary" onclick="getActivities();">@lang('Filtrer')</button>
      </div>
    </form>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="dt-responsive">
        <table id="data-table" class="table table-striped table-bordered table-hover dt-responsive nowrap">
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
              <tr class="bg-{{ $log->action->color() }}">
							<td hidden="">{{ ++$key }}</td>
                <td class="text-wrap">{{ formatDatetimeBasedOnLocale($log->date) }}</td>
                <td class="text-wrap">{{ $log->admin->getFullName() }}</td>
                <td>{{ $log->action->translated() }} </td>
								{{-- @dump(['data' => $log->details ?? ''], $log->description) --}}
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
  </div>
@endsection

@section('script')
  @include('partials._dt-scripts')
@endsection

@section('style')
  <link rel="stylesheet" href="{{ asset('assets/css/plugins/dataTables.bootstrap5.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/plugins/responsive.bootstrap5.min.css') }}">
@endsection
