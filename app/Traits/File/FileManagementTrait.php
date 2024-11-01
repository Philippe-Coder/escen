<?php

namespace App\Traits\File;

use Illuminate\Http\Request;

trait FileManagementTrait
{
	private static string $disk = 'public';

	/**
	 * Met à jour un fichier sur le serveur
	 *
	 * @param Request $request
	 * @param string $fileKey
	 * @param string $folderName
	 * @param string $fileOldName
	 * @param string|null $fileName
	 * @return string
	 */
	private function updateFile(Request $request, string $fileKey, string $folderName, string $fileOldName, string $fileName = null): string
	{
		// Appelle le helper 'update_file' avec le disque défini
		return update_file($request, $fileKey, $folderName, $fileOldName, $fileName, self::$disk);
	}

	/**
	 * Supprime un fichier sur le disque spécifié
	 *
	 * @param string $fileName
	 * @return void
	 */
	private function deleteFile(string $fileName): void
	{
		// Appelle le helper 'delete_file' avec le disque défini
		delete_file($fileName, self::$disk);
	}

	/**
	 * Stocke un fichier sur le serveur
	 *
	 * @param Request $request
	 * @param string $fileKey
	 * @param string $folderName
	 * @param string|null $fileName
	 * @return string
	 */
	private function storeFile(Request $request, string $fileKey, string $folderName, string $fileName = null): string
	{
		// Appelle le helper 'store_file' avec le disque défini
		return store_file($request, $fileKey, $folderName, $fileName, self::$disk);
	}

	/**
	 * Retourne l'URL d'accès à un fichier sur le disque spécifié
	 *
	 * @param string|null $file_name
	 * @return string
	 */
	private function getFileUrl(?string $file_name): string
	{
		// Appelle le helper 'get_file_url' avec le disque défini
		return get_file_url($file_name, self::$disk);
	}

	/**
	 * Déplace un fichier en le renommant puis retourne le chemin du nouvel emplacement
	 *
	 * @param string $oldLocation
	 * @param string $folderName
	 * @param string $fileNamePrefix
	 * @return string
	 */
	private function moveFile(string $oldLocation, string $folderName, string $fileNamePrefix = ''): string
	{
		// Appelle le helper 'move_file' avec le disque défini
		return move_file($oldLocation, $folderName, $fileNamePrefix, self::$disk);
	}
}
