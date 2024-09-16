<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BoxUserResource;
use App\Models\BoxUser;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BoxUserApiController extends Controller
{
	public function index(): AnonymousResourceCollection
	{
		return BoxUserResource::collection(
			BoxUser::query()
				->with('messages', fn(HasManyThrough $builder) => $builder->orderByDesc('created_at')->limit(5))
				->with('box.trajet.initiator')
				->whereRelation('reservation', fn($builder) => $builder->where('user_id', auth()->id()))
				->orWhereRelation('box.trajet', fn($builder) => $builder->where('user_id', auth()->id()))
				->when(
					request()->query('limite'),
					fn(Builder $builder) => $builder->limit(request()->query('limite'))
				)
				->get()
				->unique('box_uuid')
		);
	}

	public function get(string $slug): Response|BoxUserResource
	{
		if (!$boxUser = BoxUser::query()->find($slug)) {
			return __404();
		}

		return new BoxUserResource($boxUser->load([
			'messages' => fn(HasManyThrough $builder) => $builder
				->orderByDesc('created_at')
//				->paginate(20)
		]));
	}

	public function markAsRead(string $slug): Response
	{
		/**
		 * @var BoxUser $boxUser
		 */
		if (!$boxUser = BoxUser::query()->find($slug)) {
			return __404();
		}

		$boxUser->setUnreadMessagesCountToZero();

		return __200();
	}
}
