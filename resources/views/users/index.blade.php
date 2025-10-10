@extends('base', [
	'title' => __('Utilisateurs'),
	'page_name' => __('Utilisateurs'),
	'breadcrumbs' => [
		__('Utilisateurs'),
		__('Liste')
	]
])

@php
	use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
	<div class="card">
		<div class="card-header">
			<h5 class="card-title mb-0">{{ __('Liste des utilisateurs') }}</h5>
		</div>
		<div class="card-body">
			<div class="dt-responsive">
				<table id="data-table" class="table table-striped table-bordered nowrap">
					<thead>
					<tr>
						<th>#</th>
						<th>{{ __('Identité') }}</th>
						<th>{{ __('Informations') }}</th>
						<th>{{ __('Statut') }}</th>
						<th>{{ __('État du compte') }}</th>
						<th>{{ __('Actions') }}</th>
					</tr>
					</thead>
					<tbody>
					@foreach($users as $key => $user)
						<tr>
							<td class="text-wrap">{{ ++$key }}</td>
							<td class="text-wrap">
								<div class="d-flex align-items-center">
									<div class="avatar avatar-sm me-2">
										@if($user->images->isNotEmpty())
											<img src="{{ Storage::url($user->images->first()->image_path) }}" 
												 alt="{{ $user->getFullName() }}" 
												 class="avatar-img rounded-circle">
										@else
											<div class="avatar-img rounded-circle bg-primary text-white d-flex align-items-center justify-content-center">
												{{ strtoupper(substr($user->firstname, 0, 1) . substr($user->lastname, 0, 1)) }}
											</div>
										@endif
									</div>
									<div>
										<b>{{ $user->getFullName() }}</b><br>
										<small class="text-muted">{{ $user->email }}</small>
									</div>
								</div>
							</td>
							<td class="text-wrap">
								<b>{{__('Téléphone')}}</b>: {{ $user->phone ?? 'N/A' }} <br>
								<b>{{__('Genre')}}</b>: {{ $user->gender?->value ?? 'N/A' }} <br>
								<b>{{__('Département')}}</b>: {{ $user->department?->name ?? 'N/A' }} <br>
								<small class="text-muted">{{__('Inscrit le')}} {{ $user->created_at?->format('d/m/Y H:i') }}</small>
							</td>
							<td class="text-wrap">
								@if($user->status)
									@switch($user->status->value)
										@case('Acceptée')
											<span class="badge bg-success">{{ $user->status->value }}</span>
											@break
										@case('En attente')
											<span class="badge bg-warning">{{ $user->status->value }}</span>
											@break
										@case('Catégoriquement Refusée')
											<span class="badge bg-danger">{{ $user->status->value }}</span>
											@break
										@case('En attente de corrections')
											<span class="badge bg-info">{{ $user->status->value }}</span>
											@break
										@case('Bani')
											<span class="badge bg-dark">{{ $user->status->value }}</span>
											@break
										@default
											<span class="badge bg-secondary">{{ $user->status->value }}</span>
									@endswitch
								@else
									<span class="badge bg-success">Accepté</span>
								@endif
							</td>
							<td class="text-center">
								@if($user->active ?? true)
									<span class="badge bg-success">
										<i class="ti ti-check"></i> Actif
									</span>
								@else
									<span class="badge bg-danger">
										<i class="ti ti-x"></i> Désactivé
									</span>
								@endif
							</td>
							<td>
								<div class="btn-group" role="group">
									@if($user->status && $user->status->value === 'En attente')
										<a href="{{ route('users.show-verification', $user) }}" 
										   class="btn btn-sm btn-outline-primary">
											<i class="ti ti-eye"></i> {{ __('Valider') }}
										</a>
									@else
										<a href="{{ route('users.show-verification', $user) }}" 
										   class="btn btn-sm btn-outline-info">
											<i class="ti ti-eye"></i> {{ __('Voir') }}
										</a>
									@endif
									
									<!-- Bouton d'activation/désactivation -->
									@if($user->active ?? true)
										<form method="POST" action="{{ route('users.deactivate', $user) }}" class="d-inline">
											@csrf
											@method('PATCH')
											<button type="submit" class="btn btn-sm btn-outline-warning" 
													onclick="return confirm('Êtes-vous sûr de vouloir désactiver ce compte ?')">
												<i class="ti ti-ban"></i> {{ __('Désactiver') }}
											</button>
										</form>
									@else
										<form method="POST" action="{{ route('users.activate', $user) }}" class="d-inline">
											@csrf
											@method('PATCH')
											<button type="submit" class="btn btn-sm btn-outline-success">
												<i class="ti ti-check"></i> {{ __('Activer') }}
											</button>
										</form>
									@endif
								</div>
							</td>
						</tr>
					@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>
@endsection

@push('scripts')
	<script>
		$(document).ready(function() {
			$('#data-table').DataTable({
				responsive: true,
				language: {
					url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json'
				},
				order: [[0, 'desc']]
			});
		});
	</script>
@endpush
