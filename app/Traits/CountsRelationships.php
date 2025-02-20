<?php

namespace App\Traits;


trait CountsRelationships
{
	public function __get($name)
	{
		if (!str($name)->contains("_count"))
			return parent::__get($name);

		$relationName = str($name)->replace("_count", "");
		if (method_exists($this, ($methodName = $relationName->camel()->toString())))
			return $this->{$methodName}()->count();

		return null;
	}
}
