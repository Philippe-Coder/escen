<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Models\Admin;
use App\Models\Log;
use App\Models\Scopes\UserChurchDataOnly;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogController extends Controller
{
	public function index(Request $request): View
	{
		$query = Log::query()->withoutGlobalScope(UserChurchDataOnly::class);
//		dd($request->integer('per_page', 20));
		$query->when(
			$action = $request->enum('action', LogActionTypeEnum::class),
			fn($query) => $query->where('action', $action)
		)->when(
			$request->input('user_id') !== 'all',
			fn($query) => $query->where('admin_id', $request->input('user_id'))
		)->when(
			$request->input('start'),
			fn($query) => $query->whereDate('date', '>=', $request->input('start'))
		)->when(
			$request->input('end'),
			fn($query) => $query->whereDate('date', '<=', $request->input('end'))
		);

		return view('logs.index')->with([
			'logs' => $query->paginate($request->integer('per_page', 20))
		])->with([
			'action' => $action?->value ?? 'all',
			'start' => $request->input('start'),
			'end' => $request->input('end'),
			'user_id' => $request->input('user_id'),
			'per_page' => $request->integer('per_page', 20),
		])->with('admins', Admin::all())
		->with('types', LogActionTypeEnum::values());
	}
}
