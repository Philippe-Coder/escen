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
                        <!-- Détails des statuts -->
                        <div class="mt-2">
                            <div class="d-flex justify-content-around align-items-center">
                                <div class="text-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Acceptés">
                                    <div class="d-flex align-items-center justify-content-center mb-1">
                                        <i class="ti ti-check text-success me-1" style="font-size: 16px;"></i>
                                        <strong class="text-success">{{ $stats['accepted_users'] ?? 0 }}</strong>
                                    </div>
                                </div>
                                <div class="text-center" data-bs-toggle="tooltip" data-bs-placement="top" title="En attente">
                                    <div class="d-flex align-items-center justify-content-center mb-1">
                                        <i class="ti ti-clock text-warning me-1" style="font-size: 16px;"></i>
                                        <strong class="text-warning">{{ $stats['pending_users'] ?? 0 }}</strong>
                                    </div>
                                </div>
                                <div class="text-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Rejetés">
                                    <div class="d-flex align-items-center justify-content-center mb-1">
                                        <i class="ti ti-x text-danger me-1" style="font-size: 16px;"></i>
                                        <strong class="text-danger">{{ $stats['rejected_users'] ?? 0 }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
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
                        <!-- Détails des statuts -->
                        <div class="mt-2">
                            <div class="d-flex justify-content-around align-items-center">
                                <div class="text-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Validés">
                                    <div class="d-flex align-items-center justify-content-center mb-1">
                                        <i class="ti ti-check text-success me-1" style="font-size: 16px;"></i>
                                        <strong class="text-success">{{ $stats['verified_vehicles'] ?? 0 }}</strong>
                                    </div>
                                </div>
                                <div class="text-center" data-bs-toggle="tooltip" data-bs-placement="top" title="En attente">
                                    <div class="d-flex align-items-center justify-content-center mb-1">
                                        <i class="ti ti-clock text-warning me-1" style="font-size: 16px;"></i>
                                        <strong class="text-warning">{{ $stats['pending_vehicles'] ?? 0 }}</strong>
                                    </div>
                                </div>
                                <div class="text-center" data-bs-toggle="tooltip" data-bs-placement="top" title="Rejetés">
                                    <div class="d-flex align-items-center justify-content-center mb-1">
                                        <i class="ti ti-x text-danger me-1" style="font-size: 16px;"></i>
                                        <strong class="text-danger">{{ $stats['rejected_vehicles'] ?? 0 }}</strong>
                                    </div>
                                </div>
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

@push('scripts')
<script>
    // Initialiser les tooltips Bootstrap
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush

