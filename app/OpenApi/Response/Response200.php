<?php

namespace App\OpenApi\Response;


use OpenApi\Attributes\JsonContent;
use OpenApi\Attributes\Property;
use OpenApi\Attributes\Response;
use stdClass;

class Response200 extends Response
{
	public function __construct(
		string      $description = "La requête s'est bien exécutée",
		int         $response = 200,
		string      $responseMessage = "No special message for this response",
		JsonContent $jsonContent = null,
	)
	{
		if (!$jsonContent) {
			$jsonContent = new JsonContent(
				properties: [
					new Property(property: 'status', type: 'string', example: "ok"),
					new Property(property: 'code', type: 'integer', example: 200),
					new Property(property: 'message', type: 'string', example: $responseMessage)
				]
			);
		}
		parent::__construct(response: $response, description: $description, content: $jsonContent);
	}
}
