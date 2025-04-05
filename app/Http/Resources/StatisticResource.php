<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Number;

class StatisticResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'code' => $this->resource->code,
			'value' => Number::abbreviate($this->resource->value, $this->resource->value > 1000 ? 1 : 0)
		];
	}
}
