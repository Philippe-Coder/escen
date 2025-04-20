<?php

namespace App\Http\Controllers\Api;

use App\Enums\LogActionTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ProgramApiRequest;
use App\Http\Resources\ProgramResource;
use App\Models\Log;
use App\Models\Program;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProgramApiController extends Controller
{

	public function index(): AnonymousResourceCollection
	{
		return ProgramResource::collection(Program::query()
			->with('room')
			->where('church_id', auth()->user()->church_id)
			->get()
		);
	}

	public function get(string $slug): ProgramResource|Response
	{
		if (!$program = Program::query()->find($slug)) {
			return __404();
		}

		return new ProgramResource($program->load('room'));
	}

	public function store(Request $request): ProgramResource|Response
	{

		if (($validator = ProgramApiRequest::validate())->fails()) {
			return __422( $validator->errors()->first());
		}

		$program = Program::query()->create([
			...$request->except('room'),
			'church_id' => $request->user()->church_id,
			'room_id' => $request->input('room') ? Room::firstOrCreate($request->input('room'))->id : null
		]);

		Log::create(
			LogActionTypeEnum::CREATE,
			'Ajout de programme',
			$request->input('name'),
			auth()->user()->linkedAdminAccount
		);

		return new ProgramResource($program->load('room'));
	}

	public function update(Request $request, string $slug): ProgramResource|Response
	{
		if (!$program = Program::query()->find($slug)) {
			return __404();
		}

		$program->update([
			...$request->except('room'),
			'church_id' => $request->user()->church_id,
			'room_id' => $request->input('room') ? Room::firstOrCreate($request->input('room'))->id : null
		]);

		Log::create(
			LogActionTypeEnum::UPDATE,
			'Mise à jour de programme',
			$request->input('name'),
			auth()->user()->linkedAdminAccount
		);

		return new ProgramResource($program->load('room'));
	}

	public function destroy(string $slug): Response
	{
		/**
		 * @var Program $program
		 */
		if(!$program = Program::query()->find($slug)) {
			return __404();
		}

		// Vérifier si le programme a des activités associées
		if ($program->activities()->exists()) {
			return __422(getSentence('non-deletable-resource'));
		}

		// Supprimer les relations d'images et ensuite le programme
		$program->images()->delete();

		Log::create(
			LogActionTypeEnum::DELETE,
			'Suppression de programme',
			$program->name,
			auth()->user()->linkedAdminAccount
		);

		$program->delete();
		return __200(__('Programme supprimé avec succès'));
	}
}
