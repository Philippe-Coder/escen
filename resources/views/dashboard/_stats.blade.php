<div class="card mb-4">
    <div class="card-header">
        <h5 class="card-title mb-0">Aperçu des statistiques</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <!-- Utilisateurs -->
            <div class="col-md-6 col-xl-3">
                <div class="card bg-primary bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Utilisateurs</h6>
                                <h2 class="mb-0">{{ $stats['total_users'] }}</h2>
                                <small class="text-muted">+{{ $stats['users_today'] }} aujourd'hui</small>
                            </div>
                            <div class="avatar bg-primary text-white rounded-circle p-3">
                                <i class="ti ti-users fs-5"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('users.verified') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trajets -->
            <div class="col-md-6 col-xl-3">
                <div class="card bg-success bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Trajets</h6>
                                <h2 class="mb-0">{{ $stats['total_trips'] }}</h2>
                                <small class="text-muted">{{ $stats['active_trips'] }} en cours</small>
                            </div>
                            <div class="avatar bg-success text-white rounded-circle p-3">
                                <i class="ti ti-route fs-5"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('trips.index') }}" class="btn btn-sm btn-outline-success">Voir tout</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Activités -->
            <div class="col-md-6 col-xl-3">
                <div class="card bg-info bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Activités</h6>
                                <h2 class="mb-0">{{ $stats['total_activities'] }}</h2>
                                <small class="text-muted">+{{ $stats['activities_today'] }} aujourd'hui</small>
                            </div>
                            <div class="avatar bg-info text-white rounded-circle p-3">
                                <i class="ti ti-calendar-event fs-5"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('activities.index') }}" class="btn btn-sm btn-outline-info">Voir tout</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Véhicules -->
            <div class="col-md-6 col-xl-3">
                <div class="card bg-warning bg-opacity-10 border-0 h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">Véhicules</h6>
                                <h2 class="mb-0">{{ $stats['total_vehicles'] }}</h2>
                                <small class="text-muted">{{ $stats['pending_vehicles'] }} en attente</small>
                            </div>
                            <div class="avatar bg-warning text-white rounded-circle p-3">
                                <i class="ti ti-car fs-5"></i>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('vehicles.verified') }}" class="btn btn-sm btn-outline-warning">Voir tout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Derniers utilisateurs inscrits -->
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Derniers utilisateurs inscrits</h5>
        <a href="{{ route('users.verified') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Inscrit le</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stats['last_users'] as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <img src="{{ $user->avatar_url ?? asset('assets/images/avatar.png') }}" 
                                             alt="{{ $user->full_name }}" 
                                             class="rounded-circle"
                                             onerror="this.src='{{ asset('assets/images/avatar.png') }}'">
                                    </div>
                                    <span>{{ $user->full_name }}</span>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($user->validation_status === \App\Enums\UserValidationStatutEnum::PENDING->value)
                                    <span class="badge bg-warning">En attente</span>
                                @elseif($user->validation_status === \App\Enums\UserValidationStatutEnum::ACCEPTED->value)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-danger">Rejeté</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Aucun utilisateur trouvé</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

