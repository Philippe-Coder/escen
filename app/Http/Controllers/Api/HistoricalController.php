<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\HistoricalResource;

class HistoricalController extends Controller
{
	public function __invoke(): HistoricalResource
	{
		return new HistoricalResource(null);
	}
}
