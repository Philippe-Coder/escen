<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use MongoDB\Laravel\Relations\HasMany;


trait CountsRelationships
{
	public function scopeWithRelationCount($query, string $relationName)
	{
		$relation = $this->{$relationName}();

		if (!($relation instanceof HasMany)) {
			throw new \InvalidArgumentException("Relation non supportée : $relationName");
		}

		$foreignField = $relation->getForeignKeyName();
		$localField = $relation->getLocalKeyName();
		$collection = $this->getConnection()->getCollection($this->getTable());

		$pipeline = [
			[
				'$lookup' => [
					'from' => $relation->getRelated()->getTable(),
					'localField' => $localField,
					'foreignField' => $foreignField,
					'as' => $relationName
				]
			],
			[
				'$addFields' => [
					"{$relationName}_count" => ['$size' => '$' . $relationName]
				]
			]
		];

		$results = $collection->aggregate($pipeline);

		$items = collect($results)->map(function ($item) {
			return (object) $item;
		});

		return $items;
	}
}
