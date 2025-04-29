<?php

namespace App\Traits;


trait CountsRelationships
{

	protected array $relationsCountsAlias = [];

	/**
	 * Méthode magique pour gérer l'accès dynamique aux propriétés pour le comptage des relations.
	 *
	 * Cette méthode intercepte les tentatives d'accès aux propriétés et vérifie si elles
	 * demandent un comptage de relation (se terminant par "_count"). Si c'est le cas,
	 * elle appelle dynamiquement la méthode de relation correspondante et retourne
	 * le nombre d'éléments liés.
	 *
	 * @param string $name Le nom de la propriété à laquelle on accède.
	 * @return mixed|null Retourne le nombre d'éléments de la relation si elle existe,
	 *                    délègue à parent::__get() pour les propriétés non-count,
	 *                    ou null si la méthode de relation n'existe pas.
	 */
	public function __get($name)
	{
		if (!str($name)->contains("_count"))
			return parent::__get($name);

		return $this->countRelation($name);
	}

	private function countRelation(string $name): int|null
	{
		$methodName = str($name)->replace('_count', '')->camel()->toString();
		if (method_exists($this, $methodName))
			return $this->{$methodName}()->count();
		return parent::__get($name);
	}

	/**
	 * @return array
	 */
	public function getRelationsCountsAlias(): array
	{
		return $this->relationsCountsAlias;
	}

	/**
	 * @param array $relationsCountsAlias
	 */
	public function setRelationsCountsAlias(array $relationsCountsAlias): void
	{
		$this->relationsCountsAlias = $relationsCountsAlias;
	}
}
