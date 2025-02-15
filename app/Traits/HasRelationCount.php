<?php

namespace App\Traits;

use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

trait HasRelationCount
{
	/**
	 * Ajoute un champ comptant le nombre d'éléments liés via une relation.
	 *
	 * @param Builder $query
	 * @param string $relation
	 * @return Expression
	 */
	public function scopeWithCountRelation(Builder $query, string $relation): Expression
	{
		$instance = $this->newRelatedInstance($relation);

		// Nom du champ count
		$countColumn = Str::snake($relation) . '_count';

		return $query->raw(function ($collection) use ($instance, $relation, $countColumn) {
			return $collection->aggregate([
				[
					'$lookup' => [
						'from' => $instance->getTable(),
						'localField' => '_id',
						'foreignField' => $this->getForeignKey(),
						'as' => $relation
					]
				],
				[
					'$addFields' => [
						$countColumn => ['$size' => '$' . $relation]
					]
				]
			]);
		});
	}
}
