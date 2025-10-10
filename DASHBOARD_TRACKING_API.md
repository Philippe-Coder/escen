# API de Suivi des Trajets pour le Dashboard

## Problème Résolu

Le problème des icônes de voiture qui n'apparaissaient pas sur la carte du dashboard était dû à plusieurs facteurs :

1. **Erreur dans l'événement de broadcasting** : `$this->trip` au lieu de `$this->trajet`
2. **Absence d'API pour récupérer les trajets actifs** avec leurs positions GPS
3. **Positions GPS non automatiquement initialisées** lors du démarrage d'un trajet

## Solutions Implémentées

### 1. Correction de l'Événement de Broadcasting

**Fichier :** `app/Events/DriverLocationUpdated.php`
- Correction ligne 75 : `$this->trajet->id` au lieu de `$this->trip->id`

### 2. Nouvelle API pour Trajets Actifs

**Contrôleur :** `app/Http/Controllers/Api/ActiveTripsApiController.php`

#### Endpoints Disponibles :

##### GET `/api/active-trips`
Récupère tous les trajets actifs avec leurs positions GPS.

**Réponse :**
```json
{
  "success": true,
  "message": "Trajets actifs récupérés avec succès",
  "data": [
    {
      "id": "trajet_id",
      "status": "in_progress",
      "status_label": "En cours",
      "position": {
        "lat": 5.3364,
        "lng": -4.0267,
        "heading": 45.0,
        "speed": 25.5,
        "updated_at": "2024-01-01T12:00:00Z"
      },
      "driver": {
        "name": "John Doe",
        "avatar": "https://example.com/avatar.jpg"
      },
      "activity": {
        "name": "Culte du Dimanche"
      },
      "vehicle": {
        "brand": "Toyota",
        "model": "Corolla",
        "color": "Blanc",
        "type": "voiture"
      },
      "started_at": "2024-01-01T10:00:00Z",
      "paused_at": null
    }
  ],
  "count": 1,
  "timestamp": "2024-01-01T12:00:00Z"
}
```

##### GET `/api/active-trips/{trajet}`
Récupère un trajet actif spécifique avec sa position.

### 3. API Dashboard Web

**Contrôleur :** `app/Http/Controllers/DashboardController.php`

##### GET `/dashboard/active-trips-positions`
Endpoint web pour récupérer les trajets actifs (utilisé par le dashboard web).

### 4. Améliorations du Démarrage de Trajet

**Contrôleur :** `app/Http/Controllers/Api/TrajetStatusApiController.php`

Lors du démarrage d'un trajet, l'API retourne maintenant des instructions pour envoyer la position GPS :

```json
{
  "success": true,
  "message": "Trajet démarré avec succès",
  "data": { /* données du trajet */ },
  "instructions": {
    "next_step": "Veuillez commencer à envoyer votre position GPS via l'API /api/trajets/{trajet}/status/position",
    "position_endpoint": "/api/trajets/123/status/position",
    "required_fields": ["latitude", "longitude", "heading", "speed", "accuracy"]
  }
}
```

## Utilisation pour le Frontend

### 1. Récupération des Trajets Actifs

```javascript
// Pour l'application mobile (avec authentification Sanctum)
const response = await fetch('/api/active-trips', {
  headers: {
    'Authorization': 'Bearer ' + token,
    'X-API-Key': apiKey,
    'Content-Type': 'application/json'
  }
});

// Pour le dashboard web
const response = await fetch('/dashboard/active-trips-positions');
```

### 2. Affichage sur la Carte

```javascript
// Exemple d'intégration avec Google Maps ou Leaflet
function displayActiveTrips(trips) {
  trips.forEach(trip => {
    const marker = new google.maps.Marker({
      position: { lat: trip.position.lat, lng: trip.position.lng },
      map: map,
      title: `${trip.driver.name} - ${trip.activity.name}`,
      icon: {
        url: getVehicleIcon(trip.vehicle.type),
        rotation: trip.position.heading || 0
      }
    });
    
    // InfoWindow avec détails du trajet
    const infoWindow = new google.maps.InfoWindow({
      content: `
        <div>
          <h4>${trip.driver.name}</h4>
          <p><strong>Activité:</strong> ${trip.activity.name}</p>
          <p><strong>Véhicule:</strong> ${trip.vehicle.brand} ${trip.vehicle.model}</p>
          <p><strong>Statut:</strong> ${trip.status_label}</p>
          <p><strong>Vitesse:</strong> ${trip.position.speed || 0} km/h</p>
        </div>
      `
    });
    
    marker.addListener('click', () => {
      infoWindow.open(map, marker);
    });
  });
}
```

### 3. Mise à Jour en Temps Réel

```javascript
// Écouter les événements WebSocket pour les mises à jour de position
window.Echo.private(`trip.${tripId}`)
  .listen('driver.location.updated', (e) => {
    updateMarkerPosition(e.trip_id, e.position);
  });
```

## Flux de Données

1. **Démarrage du trajet** : L'app mobile appelle `/api/trajets/{trajet}/status/demarrer`
2. **Envoi de position** : L'app mobile envoie régulièrement la position via `/api/trajets/{trajet}/status/position`
3. **Stockage** : Les positions sont stockées dans `trajet_positions` et mises à jour sur le trajet
4. **Broadcasting** : Chaque mise à jour déclenche un événement WebSocket
5. **Affichage** : Le dashboard récupère les trajets actifs via `/api/active-trips` ou `/dashboard/active-trips-positions`

## Tests

### Tester l'API des Trajets Actifs

```bash
# Avec curl
curl -X GET "http://localhost:8000/api/active-trips" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "X-API-Key: YOUR_API_KEY"

# Ou avec Postman
GET /api/active-trips
Headers:
  Authorization: Bearer YOUR_TOKEN
  X-API-Key: YOUR_API_KEY
```

### Vérifier les Positions GPS

```bash
# Envoyer une position de test
curl -X POST "http://localhost:8000/api/trajets/TRAJET_ID/status/position" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "X-API-Key: YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "latitude": 5.3364,
    "longitude": -4.0267,
    "heading": 45,
    "speed": 25.5,
    "accuracy": 10
  }'
```

## Notes Importantes

1. **Authentification requise** : Toutes les APIs nécessitent une authentification Sanctum + clé API
2. **Positions GPS obligatoires** : Un trajet n'apparaît sur la carte que s'il a des coordonnées GPS
3. **États des trajets** : Seuls les trajets avec le statut `IN_PROGRESS` ou `PAUSED` sont considérés comme actifs
4. **Performance** : L'API est optimisée avec des requêtes MongoDB efficaces et des relations eager-loaded

## Prochaines Étapes

1. Tester le système de broadcasting en temps réel
2. Implémenter l'affichage des trajets sur la carte du dashboard frontend
3. Ajouter des filtres (par activité, par statut, etc.)
4. Implémenter la géolocalisation automatique lors du démarrage d'un trajet
