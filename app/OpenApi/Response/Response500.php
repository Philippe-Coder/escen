<?php

namespace App\OpenApi\Response;


use OpenApi\Attributes\{JsonContent, Property, Response};

class Response500 extends Response
{
	public function __construct(
		string      $description = "Une erreur est survenue lors du traitement",
		int         $response = 500,
		string      $responseMessage = "Une erreur inattendue est survenue",
		JsonContent $content = null
	)
	{
		if (!$content) {
			$content = new JsonContent(
				properties: [
					new Property(property: 'status', type: 'string', example: "failed"),
					new Property(property: 'code', type: 'integer', example: 500),
					new Property(property: 'message', type: 'string', example: $responseMessage),
				]
			);
		}
		parent::__construct(response: $response, description: $description, content: $content);
	}
}
