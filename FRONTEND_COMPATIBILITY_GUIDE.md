# Guide de Compatibilité Frontend/Backend

## 🔄 Changements Apportés pour la Compatibilité

### Problème Initial
Votre système frontend Flutter était très bien conçu, mais il y avait des **écarts entre les endpoints utilisés** par le frontend et ceux disponibles côté backend, ce qui expliquait pourquoi les icônes de voiture n'apparaissaient pas sur la carte du dashboard.

### ✅ Solutions Implémentées

#### 1. **Routes de Compatibilité Ajoutées**

```php
// Nouvelles routes pour compatibilité frontend Flutter
POST /api/trajets/{trajet}/update-location    // Alias pour mise à jour position
POST /api/trajets/{trajet}/positions          // Alias pour enregistrer position
GET  /api/trajets/{trajet}/positions          // Alias pour récupérer historique
GET  /api/trajets/active                      // Endpoint pour trajets actifs
```

#### 2. **Broadcasting Pusher Amélioré**

```php
// Canaux Pusher compatibles
'trip.' . $trajet->id        // Canal par ID (nouveau)
'trip-' . $trajet->slug      // Canal par slug (compatibilité Flutter)
```

#### 3. **Correction de l'Événement de Broadcasting**

```php
// Avant (ERREUR)
'trip_id' => $this->trip->id

// Après (CORRIGÉ)
'trip_id' => $this->trajet->id
```

## 📡 Mapping des Endpoints

### Endpoints Frontend → Backend

| Frontend Flutter | Backend Laravel | Status |
|------------------|-----------------|--------|
| `POST /trajets/{slug}/update-location` | `POST /api/trajets/{trajet}/update-location` | ✅ **Ajouté** |
| `POST /trajets/{slug}/positions` | `POST /api/trajets/{trajet}/positions` | ✅ **Ajouté** |
| `GET /trajets/{slug}/positions` | `GET /api/trajets/{trajet}/positions` | ✅ **Ajouté** |
| `GET /trajets/active` | `GET /api/trajets/active` | ✅ **Ajouté** |
| `POST /trajets/{slug}/status/demarrer` | `POST /api/trajets/{trajet}/status/demarrer` | ✅ **Existant** |
| `POST /trajets/{slug}/status/pause` | `POST /api/trajets/{trajet}/status/pause` | ✅ **Existant** |
| `POST /trajets/{slug}/status/reprendre` | `POST /api/trajets/{trajet}/status/reprendre` | ✅ **Existant** |
| `POST /trajets/{slug}/status/terminer` | `POST /api/trajets/{trajet}/status/terminer` | ✅ **Existant** |
| `GET /trajets/{slug}/status/etat` | `GET /api/trajets/{trajet}/status/etat` | ✅ **Existant** |

## 🔧 Changements Requis Côté Frontend

### 1. **Mise à Jour des URLs d'API**

```dart
// Avant
const String baseUrl = '/trajets';

// Après
const String baseUrl = '/api/trajets';
```

### 2. **Headers d'Authentification**

Assurez-vous que tous les appels API incluent :

```dart
final headers = {
  'Authorization': 'Bearer $token',
  'X-API-Key': '$apiKey',
  'Content-Type': 'application/json',
  'Accept': 'application/json',
};
```

### 3. **Format de Réponse Standardisé**

Toutes les APIs retournent maintenant ce format :

```json
{
  "success": true,
  "message": "Message descriptif",
  "data": { /* données */ },
  "timestamp": "2024-01-01T12:00:00Z"
}
```

## 📍 Flux de Données Corrigé

### 1. **Démarrage d'un Trajet**

```dart
// 1. Démarrer le trajet
final response = await http.post(
  '/api/trajets/$slug/status/demarrer',
  headers: headers,
);

// 2. Commencer l'envoi de position
Timer.periodic(Duration(seconds: 10), (timer) {
  sendPosition();
});

// 3. Écouter les événements Pusher
pusher.subscribe('trip-$slug').bind('driver.location.updated', (data) {
  updateMapMarker(data);
});
```

### 2. **Envoi de Position GPS**

```dart
Future<void> sendPosition() async {
  final position = await getCurrentPosition();
  
  final response = await http.post(
    '/api/trajets/$slug/update-location', // Ou /positions
    headers: headers,
    body: jsonEncode({
      'latitude': position.latitude,
      'longitude': position.longitude,
      'speed': position.speed,
      'heading': position.heading,
      'accuracy': position.accuracy,
      'timestamp': DateTime.now().millisecondsSinceEpoch,
    }),
  );
}
```

### 3. **Récupération des Trajets Actifs (Dashboard)**

```dart
Future<List<ActiveTrip>> getActiveTrips() async {
  final response = await http.get(
    '/api/trajets/active', // Nouveau endpoint
    headers: headers,
  );
  
  if (response.statusCode == 200) {
    final data = jsonDecode(response.body);
    return (data['data'] as List)
        .map((trip) => ActiveTrip.fromJson(trip))
        .toList();
  }
  
  return [];
}
```

## 🗺️ Affichage sur la Carte Dashboard

### Code d'Exemple pour Intégration

```dart
class DashboardMap extends StatefulWidget {
  @override
  _DashboardMapState createState() => _DashboardMapState();
}

class _DashboardMapState extends State<DashboardMap> {
  GoogleMapController? mapController;
  Set<Marker> markers = {};
  Timer? refreshTimer;

  @override
  void initState() {
    super.initState();
    loadActiveTrips();
    
    // Actualiser toutes les 30 secondes
    refreshTimer = Timer.periodic(Duration(seconds: 30), (_) {
      loadActiveTrips();
    });
    
    // Écouter les mises à jour temps réel
    setupPusherListeners();
  }

  Future<void> loadActiveTrips() async {
    try {
      final trips = await TripService.getActiveTrips();
      updateMarkersOnMap(trips);
    } catch (e) {
      print('❌ Erreur chargement trajets actifs: $e');
    }
  }

  void updateMarkersOnMap(List<ActiveTrip> trips) {
    setState(() {
      markers.clear();
      
      for (final trip in trips) {
        if (trip.position != null) {
          markers.add(Marker(
            markerId: MarkerId(trip.id),
            position: LatLng(
              trip.position!.latitude,
              trip.position!.longitude,
            ),
            icon: getVehicleIcon(trip.vehicle?.type),
            rotation: trip.position!.heading ?? 0,
            infoWindow: InfoWindow(
              title: '🚗 ${trip.driver.name}',
              snippet: '📍 ${trip.activity.name}\n⚡ ${trip.position!.speed?.toStringAsFixed(1) ?? 0} km/h',
            ),
          ));
        }
      }
    });
  }

  void setupPusherListeners() {
    // Écouter les mises à jour de position en temps réel
    // Implementation dépend de votre setup Pusher
  }

  BitmapDescriptor getVehicleIcon(String? vehicleType) {
    switch (vehicleType?.toLowerCase()) {
      case 'voiture':
        return BitmapDescriptor.defaultMarkerWithHue(BitmapDescriptor.hueBlue);
      case 'moto':
        return BitmapDescriptor.defaultMarkerWithHue(BitmapDescriptor.hueOrange);
      case 'bus':
        return BitmapDescriptor.defaultMarkerWithHue(BitmapDescriptor.hueGreen);
      default:
        return BitmapDescriptor.defaultMarker;
    }
  }

  @override
  Widget build(BuildContext context) {
    return GoogleMap(
      onMapCreated: (GoogleMapController controller) {
        mapController = controller;
      },
      markers: markers,
      initialCameraPosition: CameraPosition(
        target: LatLng(5.3364, -4.0267), // Abidjan
        zoom: 12,
      ),
    );
  }

  @override
  void dispose() {
    refreshTimer?.cancel();
    super.dispose();
  }
}
```

## 🚀 Étapes de Migration

### Phase 1: Mise à Jour des URLs (Immédiat)
1. Changer tous les appels API de `/trajets` vers `/api/trajets`
2. Ajouter les headers d'authentification requis
3. Tester les endpoints de statut existants

### Phase 2: Intégration des Nouvelles APIs (1-2 jours)
1. Utiliser `/api/trajets/active` pour récupérer les trajets actifs
2. Implémenter l'affichage des marqueurs sur la carte dashboard
3. Tester le système de mise à jour en temps réel

### Phase 3: Optimisation (Optionnel)
1. Implémenter la mise en cache des positions
2. Optimiser la fréquence des appels API
3. Ajouter des filtres sur la carte (par activité, statut, etc.)

## ✅ Résultat Attendu

Après ces changements, vous devriez voir :

1. **Icônes de voiture** apparaître sur la carte du dashboard dès qu'un trajet est démarré
2. **Mises à jour en temps réel** des positions via Pusher
3. **Informations détaillées** sur chaque trajet (conducteur, activité, véhicule, vitesse)
4. **Compatibilité totale** entre votre frontend Flutter et le backend Laravel

## 🔍 Debug et Tests

### Vérifier que tout fonctionne :

```bash
# 1. Tester l'API des trajets actifs
curl -X GET "http://localhost:8000/api/trajets/active" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "X-API-Key: YOUR_API_KEY"

# 2. Tester l'envoi de position
curl -X POST "http://localhost:8000/api/trajets/TRAJET_ID/update-location" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "X-API-Key: YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{
    "latitude": 5.3364,
    "longitude": -4.0267,
    "speed": 25.5,
    "heading": 45
  }'
```

Le problème des icônes manquantes devrait maintenant être résolu ! 🎉
