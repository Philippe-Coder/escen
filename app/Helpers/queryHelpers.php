<?php

use MongoDB\Laravel\Eloquent\Builder;

if (!function_exists("addWithClause")) {
	function addWithClause(Builder $query, string $relation, array $conditions, string $alias = ""): Builder
	{
		return $query->with([
			$relation => function ($builder) use ($relation, $conditions, $alias) {
				$builder->raw(function ($collection) use ($relation, $conditions, $alias) {
					return $collection->aggregate([
						['$match' => $conditions],
						['$count' => $alias ?? str($relation)->snake()->lower() . '_count']
					]);
				});
			}
		]);
	}
}
