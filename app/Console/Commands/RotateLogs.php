<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;

class RotateLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:rotate-logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Renomme le fichier laravel.log avec le format mois_annee et en crée un nouveau';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $logPath = storage_path('logs/laravel.log');

        // Vérifier si le fichier de log existe
        if (!file_exists($logPath)) {
            $this->warn("Le fichier de log n'existe pas: " . $logPath);
            return 1;
        }

        // Vérifier si le fichier de log est vide
        if (filesize($logPath) === 0) {
            $this->info('Le fichier de log est vide, aucune action nécessaire.');
            return 0;
        }

        // Créer le dossier de l'année s'il n'existe pas
        $year = now()->format('Y');
        $yearPath = storage_path('logs/' . $year);
        if (!file_exists($yearPath)) {
            mkdir($yearPath, 0755, true);
        }

        // Créer le nom du fichier de destination (01_january.log)
        $monthNumber = now()->format('m');
        $monthName = strtolower(now()->format('F'));
        $newLogName = "{$monthNumber}_{$monthName}.log";
        $newLogPath = "{$yearPath}/{$newLogName}";

        try {
            // Renommer le fichier de log actuel
            rename($logPath, $newLogPath);

            // Créer un nouveau fichier laravel.log vide
            file_put_contents($logPath, '');

            // Changer les permissions pour s'assurer que les fichiers sont accessibles
            chmod($logPath, 0664);
            if (file_exists($newLogPath)) {
                chmod($newLogPath, 0664);
            }

            $this->info('Rotation des logs effectuée avec succès !');
            $this->line("Ancien log sauvegardé sous: " . $newLogPath);

            return 0;

        } catch (Exception $e) {
            $this->error('Erreur lors de la rotation des logs: ' . $e->getMessage());
            return 1;
        }
    }
}
