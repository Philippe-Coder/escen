/**
 * Gestion du suivi en temps réel des trajets
 */
class RealTimeTracking {
    /**
     * Initialiser le suivi en temps réel
     * @param {Object} options - Options de configuration
     * @param {string} options.tripId - ID du trajet à suivre
     * @param {string} options.authEndpoint - URL de l'endpoint d'authentification
     * @param {Function} options.onLocationUpdate - Callback appelé à chaque mise à jour de position
     * @param {Function} options.onError - Callback appelé en cas d'erreur
     */
    constructor(options) {
        this.tripId = options.tripId;
        this.authEndpoint = options.authEndpoint || '/broadcasting/auth';
        this.onLocationUpdate = options.onLocationUpdate || (() => {});
        this.onError = options.onError || console.error;
        
        this.channel = null;
        this.echo = null;
        this.initialized = false;
    }
    
    /**
     * Initialiser la connexion Echo et s'abonner aux mises à jour
     */
    init() {
        if (this.initialized) {
            console.warn('RealTimeTracking est déjà initialisé');
            return Promise.resolve();
        }
        
        // Vérifier que la bibliothèque Echo est disponible
        if (typeof Echo === 'undefined') {
            const error = new Error('Echo n\'est pas chargé. Assurez-vous d\'inclure la bibliothèque Laravel Echo.');
            this.onError(error);
            return Promise.reject(error);
        }
        
        // Configurer Echo avec le point de terminaison d'authentification personnalisé
        this.echo = new Echo({
            broadcaster: 'pusher',
            key: process.env.MIX_PUSHER_APP_KEY,
            wsHost: window.location.hostname,
            wsPort: process.env.MIX_PUSHER_PORT || 6001,
            wssPort: process.env.MIX_PUSHER_PORT || 6001,
            forceTLS: (process.env.MIX_PUSHER_SCHEME || 'https') === 'https',
            enabledTransports: ['ws', 'wss'],
            authEndpoint: this.authEndpoint,
            auth: {
                headers: {
                    'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]')?.content || '',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            },
        });
        
        // S'abonner au canal privé du trajet
        this.channel = this.echo.private(`trip.${this.tripId}`);
        
        // Écouter les mises à jour de position
        this.channel
            .listen('.driver.location.updated', (data) => {
                this.onLocationUpdate(data.position);
            })
            .error((error) => {
                console.error('Erreur de connexion au canal:', error);
                this.onError(error);
            });
        
        this.initialized = true;
        console.log(`Suivi en temps réel activé pour le trajet ${this.tripId}`);
        
        return Promise.resolve();
    }
    
    /**
     * Arrêter le suivi et nettoyer les ressources
     */
    disconnect() {
        if (!this.initialized) {
            return;
        }
        
        if (this.channel) {
            this.channel.stopListening('.driver.location.updated');
            this.echo.leave(`trip.${this.tripId}`);
        }
        
        if (this.echo) {
            this.echo.disconnect();
        }
        
        this.initialized = false;
        console.log(`Suivi en temps réel désactivé pour le trajet ${this.tripId}`);
    }
    
    /**
     * Mettre à jour la position du conducteur
     * @param {Object} position - Position à envoyer
     * @param {number} position.latitude - Latitude
     * @param {number} position.longitude - Longitude
     * @param {number} [position.heading] - Direction en degrés
     * @param {number} [position.speed] - Vitesse en m/s
     * @param {number} [position.accuracy] - Précision en mètres
     * @returns {Promise<Object>} Réponse du serveur
     */
    updateDriverPosition(position) {
        if (!this.initialized) {
            return Promise.reject(new Error('RealTimeTracking n\'est pas initialisé'));
        }
        
        const url = `/api/trajets/${this.tripId}/position`;
        
        return fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]')?.content || '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                ...position,
                timestamp: Date.now(),
            }),
        })
        .then(response => response.json())
        .catch(error => {
            console.error('Erreur lors de la mise à jour de la position:', error);
            this.onError(error);
            throw error;
        });
    }
    
    /**
     * Obtenir la position actuelle du conducteur
     * @returns {Promise<Object>} Position actuelle
     */
    getDriverPosition() {
        const url = `/api/trajets/${this.tripId}/position`;
        
        return fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                return data.data;
            }
            throw new Error(data.message || 'Erreur lors de la récupération de la position');
        })
        .catch(error => {
            console.error('Erreur lors de la récupération de la position:', error);
            this.onError(error);
            throw error;
        });
    }
    
    /**
     * Obtenir l'historique des positions
     * @param {Object} [options] - Options de requête
     * @param {string} [options.startDate] - Date de début au format ISO
     * @param {string} [options.endDate] - Date de fin au format ISO
     * @returns {Promise<Array>} Liste des positions
     */
    getPositionHistory(options = {}) {
        const params = new URLSearchParams();
        
        if (options.startDate) params.append('start_date', options.startDate);
        if (options.endDate) params.append('end_date', options.endDate);
        
        const queryString = params.toString();
        const url = `/api/trajets/${this.tripId}/positions/history${queryString ? `?${queryString}` : ''}`;
        
        return fetch(url, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data) {
                return data.data.positions || [];
            }
            throw new Error(data.message || 'Erreur lors de la récupération de l\'historique');
        })
        .catch(error => {
            console.error('Erreur lors de la récupération de l\'historique:', error);
            this.onError(error);
            throw error;
        });
    }
}

// Exporter la classe pour une utilisation globale ou modulaire
try {
    // Support pour les modules ES6
    if (typeof module !== 'undefined' && module.exports) {
        module.exports = RealTimeTracking;
    } else if (typeof window !== 'undefined') {
        // Exposer globalement pour une utilisation sans bundler
        window.RealTimeTracking = RealTimeTracking;
    }
} catch (e) {
    console.warn('Impossible d\'exporter RealTimeTracking:', e);
}
