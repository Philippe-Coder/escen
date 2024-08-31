<?php

namespace App\OpenApi\Response;


use OpenApi\Attributes\{JsonContent, Property, Response};

class Response422 extends Response
{
	public function __construct(
		string      $description = "Le mot de passe est obligatoire",
		JsonContent $content = null
	)
	{
		if (!$content) {
			$content = new JsonContent(
				properties: [
					new Property(property: 'message', type: 'string', example: $description),
					new Property(property: 'status', type: 'string', example: "Validation failed"),
					new Property(property: 'code', type: 'integer', example: 422),
				]
			);
		}
		parent::__construct(response: 422, description: $description, content: $content);
	}
}
