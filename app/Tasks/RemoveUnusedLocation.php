<?php

namespace App\Tasks;

use App\Models\Location;

class RemoveUnusedLocation
{
	public function __invoke(): void
	{
		Location::query()->whereDoesntHave('activities')->whereDoesntHave('impactFamilies')->delete();
	}
}
