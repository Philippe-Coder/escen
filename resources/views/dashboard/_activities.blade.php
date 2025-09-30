@php
    use Illuminate\Support\Facades\Storage;
@endphp

<!-- Activités -->
<div class="row">
    <!-- Activités récentes -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Dernières activités</h5>
                <a href="{{ route('activities.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @if(isset($recentActivities) && $recentActivities->count() > 0)
                        @foreach($recentActivities as $activity)
                            <a href="{{ route('activities.show', (string) $activity['_id']) }}" class="list-group-item list-group-item-action" 
                               title="Voir les détails de {{ $activity['name'] ?? 'cette activité' }}"
                               data-activity-id="{{ $activity['_id'] }}">
                                <div class="d-flex align-items-center">
                                    @if(isset($activity['image']) && isset($activity['image']['image_path']))
                                        <div class="avatar avatar-sm me-3">
                                            <img src="{{ Storage::url($activity['image']['image_path']) }}" 
                                                 alt="{{ $activity['name'] }}" 
                                                 class="rounded"
                                                 onerror="this.src='{{ asset('assets/images/empty-image.png') }}'"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        </div>
                                    @else
                                        <div class="avatar avatar-sm bg-light text-primary rounded me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="ti ti-activity"></i>
                                        </div>
                                    @endif
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $activity['name'] ?? 'Activité sans nom' }}</h6>
                                        <small class="text-muted">
                                            {{ isset($activity['created_at']) ? \Carbon\Carbon::parse($activity['created_at']->toDateTime())->diffForHumans() : 'Date inconnue' }}
                                        </small>
                                    </div>
                                    <span class="badge bg-primary rounded-pill">{{ $activity['trajets_count'] ?? 0 }} trajets</span>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="p-3 text-center text-muted">
                            Aucune activité récente
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Activités populaires -->
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Activités populaires</h5>
                <a href="{{ route('activities.index') }}" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @if(isset($popularActivities) && $popularActivities->count() > 0)
                        @php
                            $maxTrips = $popularActivities->max('trajets_count') ?? 1;
                        @endphp
                        @foreach($popularActivities as $activity)
                            <a href="{{ route('activities.show', (string) $activity['_id']) }}" class="list-group-item list-group-item-action"
                               title="Voir les détails de {{ $activity['name'] ?? 'cette activité' }}"
                               data-activity-id="{{ $activity['_id'] }}">
                                <div class="d-flex align-items-center">
                                    @if(isset($activity['image']) && isset($activity['image']['image_path']))
                                        <div class="avatar avatar-sm me-3">
                                            <img src="{{ Storage::url($activity['image']['image_path']) }}" 
                                                 alt="{{ $activity['name'] }}" 
                                                 class="rounded"
                                                 onerror="this.src='{{ asset('assets/images/empty-image.png') }}'"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        </div>
                                    @else
                                        <div class="avatar avatar-sm bg-light text-warning rounded me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            <i class="ti ti-flame"></i>
                                        </div>
                                    @endif
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0">{{ $activity['name'] ?? 'Activité sans nom' }}</h6>
                                        <div class="progress mt-1" style="height: 5px;">
                                            @php
                                                $width = $maxTrips > 0 ? (($activity['trajets_count'] ?? 0) / $maxTrips) * 100 : 0;
                                            @endphp
                                            <div class="progress-bar bg-warning" role="progressbar" 
                                                 style="width: {{ $width }}%" 
                                                 aria-valuenow="{{ $activity['trajets_count'] ?? 0 }}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="{{ $maxTrips }}">
                                            </div>
                                        </div>
                                    </div>
                                    <span class="badge bg-warning rounded-pill ms-2">{{ $activity['trajets_count'] ?? 0 }} trajets</span>
                                </div>
                            </a>
                        @endforeach
                    @else
                        <div class="p-3 text-center text-muted">
                            Aucune activité populaire
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Debug des clics sur les activités
    const activityLinks = document.querySelectorAll('a[data-activity-id]');
    console.log('Liens d\'activités trouvés:', activityLinks.length);
    
    activityLinks.forEach((link, index) => {
        const href = link.getAttribute('href');
        const activityId = link.getAttribute('data-activity-id');
        console.log(`Lien ${index + 1}:`, {
            href: href,
            id: activityId,
            element: link
        });
        
        link.addEventListener('click', function(e) {
            console.log('Clic sur activité:', {
                id: activityId,
                href: href,
                name: this.querySelector('h6')?.textContent || 'Nom non trouvé'
            });
            
            // Vérifier si le lien est valide
            if (!href || href === '#' || href === '') {
                e.preventDefault();
                alert('Erreur: Lien non valide pour cette activité (href: ' + href + ')');
                return false;
            }
            
            // Test de navigation
            console.log('Navigation vers:', href);
        });
    });
});
</script>
