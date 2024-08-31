<?php

namespace App\OpenApi\Parameter;

use OpenApi\Attributes\Parameter;

class RequiredParameter extends Parameter
{
	public function __construct(string $name, string $description, $exemple = null, string $in = 'query')
	{
		parent::__construct(name: $name, description: $description, in: $in, required: true, example: $exemple);
	}
}
