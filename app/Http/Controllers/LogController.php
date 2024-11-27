<?php

namespace App\Http\Controllers;

use App\Enums\LogActionTypeEnum;
use App\Models\Admin;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LogController extends Controller
{
	public function index(): View
	{
		return view('logs.index')->with([
			'logs' => Log::query()
				->orderByDesc('created_at')
				->paginate(20)
		])->with('data', [
			'action' => 'all',
			'start_date' => null,
			'end_date' => null,
			'user_id' => null,
		])->with(
			'types', LogActionTypeEnum::values()
		)->with('admins', Admin::all());
	}

	public function filter(Request $request): View
	{
		$query = Log::query()->orderByDesc('created_at');

		$query->when(
			$action = $request->enum('action', LogActionTypeEnum::class),
			fn($query) => $query->where('action', $action)
		)->when(
			$request->input('user_id'),
			fn($query) => $query->where('user_id', $request->input('user_id'))
		)->when(
			$request->input('start'),
			fn($query) => $query->whereDate('date', '>=', $request->input('start'))
		)->when(
			$request->input('end'),
			fn($query) => $query->whereDate('date', '<=', $request->input('end'))
		);

		return view('logs.index')->with([
			'logs' => $query->paginate(20)
		])->with(['query', [
			'action' => $action,
			'start_date' => $request->input('start_date'),
			'end_date' => $request->input('end_date'),
			'user_id' => $request->input('user_id'),
		]]);
	}
}
