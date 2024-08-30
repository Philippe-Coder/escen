<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *   version="1.0",
 *   title="Application administrative et backend de l'application mobile de covoiturage de ICC",
 *   description="Cette application fournie les ressources nécessaires au bon fonctionnement de l'apllicaiton mobile de covoiturage de ICC-Togo",
 *   @OA\Contact(
 *      email="contact@neostart.tech"
 *   )
 * )
 *+
 * @OA\Server(
 *   url="https://a-fournir.tg",
 *   description="Serveur de test"
 * )
 */
class Controller extends BaseController
{
	use AuthorizesRequests, ValidatesRequests;
}
