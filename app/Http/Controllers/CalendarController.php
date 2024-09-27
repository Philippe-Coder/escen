<?php

namespace App\Http\Controllers;

use Illuminate\Http\{Request, Response};
use Illuminate\View\View;

class CalendarController extends Controller
{
	public function show(): View
	{
		return view('calendar.calendar');
	}

	public function load(Request $request): Response
	{
//		$request;
		return __200();
	}
}
