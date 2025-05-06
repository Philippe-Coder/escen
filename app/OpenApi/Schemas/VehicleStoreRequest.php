<?php

namespace App\OpenApi\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
	schema: 'VehicleStoreRequest',
	required: [
		'brand', 'model', 'immatriculation', 'color', 'places', 'image',
		'type', 'visiteTechniqueIssueDate', 'visiteTechniqueExpirationDate',
		'visiteTechniqueReference'
	],
	properties: [
		new OA\Property(property: 'brand', type: 'string', example: 'Toyota'),
		new OA\Property(property: 'model', type: 'string', example: 'Corolla'),
		new OA\Property(property: 'immatriculation', type: 'string', example: 'AB-123-CD'),
		new OA\Property(property: 'color', type: 'string', example: 'Noir'),
		new OA\Property(property: 'places', type: 'integer', example: 5),
		new OA\Property(property: 'image', type: 'string', format: 'binary'),

		new OA\Property(property: 'type', type: 'string', enum: ['Voiture', 'Moto', 'Tricycle', 'Bus'], example: 'SUV'),

		new OA\Property(property: 'visiteTechniqueReference', type: 'string', example: 'VT-2024-001'),
		new OA\Property(property: 'visiteTechniqueIssueDate', type: 'string', format: 'date', example: '2024-01-01'),
		new OA\Property(property: 'visiteTechniqueExpirationDate', type: 'string', format: 'date', example: '2025-01-01'),
		new OA\Property(property: 'visiteTechnique', type: 'string', format: 'binary'),

		new OA\Property(property: 'carteGrise', type: 'string', format: 'binary'),
		new OA\Property(property: 'carteGriseReference', type: 'string', example: 'CG-2024-XYZ'),

		new OA\Property(property: 'assurance', type: 'string', format: 'binary'),
		new OA\Property(property: 'assuranceIssueDate', type: 'string', format: 'date', example: '2024-02-01'),
		new OA\Property(property: 'assuranceExpirationDate', type: 'string', format: 'date', example: '2025-02-01'),
		new OA\Property(property: 'assuranceReference', type: 'string', example: 'ASSR-2024-789'),
		new OA\Property(property: 'assuranceCompany', type: 'string', example: 'AXA'),

		new OA\Property(property: 'tvm', type: 'string', format: 'binary'),
		new OA\Property(property: 'tvmYear', type: 'string', example: '2024'),
		new OA\Property(property: 'tvmReference', type: 'string', example: 'TVM-2024-456'),
	],
	type: 'object'
)]
class VehicleStoreRequest
{
}
