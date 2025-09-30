// Initialisation de la carte Google Maps
function initMap() {
    // Vérifier si l'élément map existe
    const mapElement = document.getElementById('map');
    if (!mapElement) return;

    // Coordonnées par défaut (centre de la France)
    const defaultCenter = { lat: 46.603354, lng: 1.888334 };
    
    // Initialisation de la carte
    const map = new google.maps.Map(mapElement, {
        zoom: 6,
        center: defaultCenter,
        mapTypeControl: true,
        streetViewControl: false,
        fullscreenControl: true,
    });

    // Vérifier si des données de trajet sont disponibles
    const tripData = window.tripData || null;
    
    if (tripData) {
        // Afficher le trajet sur la carte
        displayTripOnMap(map, tripData);
    }
}

// Afficher un trajet sur la carte
function displayTripOnMap(map, tripData) {
    const directionsService = new google.maps.DirectionsService();
    const directionsRenderer = new google.maps.DirectionsRenderer({
        map: map,
        suppressMarkers: false,
        polylineOptions: {
            strokeColor: '#1e40af',
            strokeWeight: 5,
            strokeOpacity: 0.8
        }
    });

    const request = {
        origin: { lat: parseFloat(tripData.start_lat), lng: parseFloat(tripData.start_lng) },
        destination: { lat: parseFloat(tripData.end_lat), lng: parseFloat(tripData.end_lng) },
        travelMode: google.maps.TravelMode.DRIVING
    };

    directionsService.route(request, function(result, status) {
        if (status === 'OK') {
            directionsRenderer.setDirections(result);
            
            // Ajuster le zoom pour afficher tout le trajet
            const bounds = new google.maps.LatLngBounds();
            result.routes[0].legs.forEach(leg => {
                bounds.extend(leg.start_location);
                bounds.extend(leg.end_location);
            });
            map.fitBounds(bounds);
            
            // Ajouter un marqueur pour la position actuelle du conducteur
            if (tripData.driver_position) {
                addDriverMarker(map, tripData.driver_position);
            }
        }
    });
}

// Ajouter un marqueur pour la position actuelle du conducteur
function addDriverMarker(map, position) {
    return new google.maps.Marker({
        position: {
            lat: parseFloat(position.lat),
            lng: parseFloat(position.lng)
        },
        map: map,
        icon: {
            url: 'https://maps.google.com/mapfiles/ms/icons/car.png',
            scaledSize: new google.maps.Size(40, 40)
        },
        title: 'Position actuelle du conducteur'
    });
}

// Mettre à jour la position du conducteur en temps réel
function updateDriverPosition(position) {
    // Implémentez la logique de mise à jour de la position ici
    // Cette fonction sera appelée à chaque mise à jour de position
}

// Initialiser la carte lorsque la page est chargée
document.addEventListener('DOMContentLoaded', function() {
    // Charger l'API Google Maps de manière asynchrone
    const script = document.createElement('script');
    script.src = `https://maps.googleapis.com/maps/api/js?key=${window.googleMapsApiKey}&callback=initMap&libraries=places`;
    script.async = true;
    script.defer = true;
    document.head.appendChild(script);
});
