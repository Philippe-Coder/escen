<?php

namespace App\Models\Tools;

use MongoDB\Laravel\Eloquent\Builder;

class CustomBuilder extends Builder
{

	public function whereColumn($first, $operator = null, $second = null, $boolean = 'and'): CustomBuilder
	{
		if (!in_array($operator, ['=', '>', '<', '>=', '<='])) {
			throw new \InvalidArgumentException("L'opérateur '$operator' n'est pas pris en charge.");
		}

		$operatorsMap = [
			'=' => '$eq',
			'>' => '$gt',
			'<' => '$lt',
			'>=' => '$gte',
			'<=' => '$lte',
		];

		return $this->whereRaw([
			'$expr' => [
				$operatorsMap[$operator] => ['$' . $first, '$' . $second]
			]
		]);
	}
}
