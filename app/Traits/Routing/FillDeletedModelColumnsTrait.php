<?php

namespace App\Traits\Routing;

use Illuminate\Database\Eloquent\SoftDeletes;

trait FillDeletedModelColumnsTrait
{
	use SoftDeletes;

	private const DELETED_DATA_TEXT = 'Donnée supprimée';

	public static function bootFillDeletedModelColumnsTrait(): void
	{
		static::deleting(function ($model) {
			foreach (self::$deletableColumns as $column) {
				$model->{$column} = self::DELETED_DATA_TEXT;
			}
			$model->save();
		});
	}
}
