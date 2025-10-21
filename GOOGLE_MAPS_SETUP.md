# Configuration Google Maps API

## Problème résolu
L'erreur "RefererNotAllowedMapError" indique que la clé API Google Maps n'est pas correctement configurée.

## Solution

### 1. Obtenir une clé API Google Maps

1. **Aller sur Google Cloud Console**
   - Visitez : https://console.cloud.google.com/

2. **Créer ou sélectionner un projet**
   - Créez un nouveau projet ou sélectionnez un projet existant

3. **Activer l'API Google Maps**
   - Allez dans "APIs & Services" > "Library"
   - Recherchez "Maps JavaScript API"
   - Cliquez sur "Enable"

4. **Créer une clé API**
   - Allez dans "APIs & Services" > "Credentials"
   - Cliquez sur "Create Credentials" > "API Key"
   - Copiez la clé générée

### 2. Configurer la clé API dans Laravel

1. **Modifier le fichier .env**
   ```bash
   GOOGLE_MAPS_API_KEY=votre_vraie_cle_api_ici
   ```

2. **Redémarrer le serveur**
   ```bash
   php artisan config:clear
   php artisan view:clear
   ```

### 3. Sécuriser la clé API (Recommandé)

1. **Dans Google Cloud Console**
   - Allez dans "APIs & Services" > "Credentials"
   - Cliquez sur votre clé API
   - Dans "Application restrictions" :
     - Choisissez "HTTP referrers (web sites)"
     - Ajoutez vos domaines autorisés :
       - `http://localhost:8000/*` (pour le développement)
       - `https://votre-domaine.com/*` (pour la production)

2. **Limiter les APIs**
   - Dans "API restrictions"
   - Sélectionnez "Restrict key"
   - Choisissez "Maps JavaScript API"

### 4. Gestion d'erreur automatique

L'application gère maintenant automatiquement les cas suivants :

- **Clé API manquante** : Affiche un message "Configuration requise"
- **Clé API invalide** : Affiche un message d'erreur d'authentification
- **Erreur de chargement** : Affiche un message d'erreur générique

### 5. Test de configuration

1. Rechargez le dashboard
2. La carte devrait s'afficher correctement
3. Si vous voyez encore des erreurs, vérifiez :
   - Que la clé API est correcte dans le fichier `.env`
   - Que l'API Maps JavaScript est activée
   - Que les restrictions de domaine permettent votre domaine

## État actuel

✅ **Résolu** : Gestion d'erreur automatique ajoutée
✅ **Résolu** : Messages informatifs pour l'utilisateur
⚠️ **Action requise** : Configurer une vraie clé API Google Maps

## Notes importantes

- Sans clé API valide, la carte ne s'affichera pas mais n'empêchera plus le reste du dashboard de fonctionner
- L'application fonctionne normalement même sans Google Maps
- Une fois la clé API configurée, la carte s'affichera automatiquement