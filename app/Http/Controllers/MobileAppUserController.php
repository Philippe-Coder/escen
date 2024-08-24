<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class MobileAppUserController extends Controller
{
	public function index(): View
	{
		return view('app-users.index')->with(User::all());
	}

	public function show(User $user): View
	{
		return view('app-users.show', compact('user'));
	}
}
