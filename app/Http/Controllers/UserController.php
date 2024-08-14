<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
	// 1 - Liste des utilisateurs dont le compte n'a pas encore été validé

	// 2 - Liste des utilisateurs dont les comptes ont été validés

	// 3 - Interface de validation de l'identité

	// 4 - Logique de validation d'identité

	public function test(Request $request, User $user): RedirectResponse
	{
		$user->update([
			'validated_at' => now(),
			'admin_id' => $request->user()->id
		]);

		return to_route('la-route')->with('success', __('Compte confirmé avec succès'));
	}
}
