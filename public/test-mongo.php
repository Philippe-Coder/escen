<?php

try {
    // Inclure l'autoloader de Composer
    require __DIR__ . '/../vendor/autoload.php';

    // Charger les variables d'environnement
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
    $dotenv->load();

    // Configuration de la connexion
    $client = new MongoDB\Client($_ENV['DB_CONNECTION_STRING'] ?? 'mongodb://localhost:27017');
    
    // Tester la connexion
    $databases = $client->listDatabases();
    
    echo "<h2>Connexion à MongoDB réussie !</h2>";
    echo "<h3>Bases de données disponibles :</h3>";
    echo "<ul>";
    foreach ($databases as $database) {
        echo "<li>" . $database->getName() . "</li>";
    }
    echo "</ul>";
    
} catch (Exception $e) {
    echo "<h2>Erreur de connexion à MongoDB :</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
    
    // Afficher les informations de configuration
    echo "<h3>Configuration :</h3>";
    echo "<pre>";
    echo "DB_CONNECTION_STRING: " . ($_ENV['DB_CONNECTION_STRING'] ?? 'Non défini') . "\n";
    echo "DB_HOST: " . ($_ENV['DB_HOST'] ?? 'Non défini') . "\n";
    echo "DB_PORT: " . ($_ENV['DB_PORT'] ?? 'Non défini') . "\n";
    echo "DB_DATABASE: " . ($_ENV['DB_DATABASE'] ?? 'Non défini') . "\n";
    echo "</pre>";
    
    // Afficher les extensions chargées
    echo "<h3>Extensions PHP chargées :</h3>";
    echo "<pre>";
    print_r(get_loaded_extensions());
    echo "</pre>";
}
