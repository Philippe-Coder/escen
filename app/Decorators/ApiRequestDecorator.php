<?php

namespace App\Decorators;

use App\Contracts\ApiRequestInterface;

/**
 * @author SOSSOU-GAH Ézéchiel
 * @package Covoiturage
 * @created 2024-08-18
 *
 * Classe abstraite ApiRequestDecorator
 *
 * Cette classe implémente l'interface `ApiRequestInterface` et fournit des implémentations
 * par défaut pour les méthodes définies dans cette interface. Elle utilise le pattern
 * du "décorateur", permettant aux classes enfants de modifier ou d'étendre ces comportements.
 *
 * Les méthodes retournent des tableaux vides par défaut, mais elles peuvent être redéfinies
 * dans les classes concrètes qui héritent de cette classe abstraite.
 */
abstract class ApiRequestDecorator implements ApiRequestInterface
{
	/**
	 * Retourne les règles de validation de la requête.
	 *
	 * Cette méthode retourne un tableau vide par défaut, mais elle peut être
	 * surchargée dans une classe concrète pour fournir des règles de validation spécifiques.
	 *
	 * @return array
	 */
	public static function rules(): array
	{
		return [];
	}

	/**
	 * Retourne les messages de validation de la requête.
	 *
	 * Cette méthode retourne un tableau vide par défaut. Les classes enfants peuvent
	 * la redéfinir pour retourner des messages de validation personnalisés.
	 *
	 * @return array
	 */
	public static function messages(): array
	{
		return [];
	}

	/**
	 * Retourne les noms des attributs de la requête.
	 *
	 * Cette méthode retourne un tableau vide par défaut. Les classes concrètes
	 * peuvent la redéfinir pour associer des noms personnalisés aux attributs de la requête.
	 *
	 * @return array
	 */
	public static function attributes(): array
	{
		return [];
	}

	/**
	 * Retourne un tableau contenant les règles de validation, les messages d'erreur et les attributs.
	 *
	 * Cette méthode agrège les résultats des méthodes `rules()`, `messages()` et `attributes()`
	 * en un seul tableau, permettant une gestion unifiée des outils de validation.
	 * Elle peut être redéfinie pour fournir des outils de validation supplémentaires.
	 *
	 * @return array
	 */
	public static function validationTools(): array
	{
		return [
			static::rules(),
			static::messages(),
			static::attributes(),
		];
	}
}
