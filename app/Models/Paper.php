<?php

namespace App\Models;

use App\Enums\PaperEnum;
use App\Traits\Routing\GenerateUniqueSlugTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property Collection<array-key, Image> $images
 * @property Vehicle|User $identifiable
 * @property PaperEnum $type
 * @property Carbon $expiration_date
 * @property Carbon $issue_date
 */
class Paper extends Model
{
	use GenerateUniqueSlugTrait;

	protected $casts = [
		'type' => PaperEnum::class,
		'is_valide' => 'bool',
		'expiration_date' => 'datetime',
		'issue_date' => 'datetime',
	];

	protected $guarded = [
		'id', 'created_at', 'updated_at'
	];

	/**
	 * Cette relation permet d'accéder aux images d'un papier
	 * Ces images peuvent être un recto ou un verso de la même pièce.
	 *
	 * @return MorphMany
	 */
	public function images(): MorphMany
	{
		return $this->morphMany(Image::class, 'imageable');
	}

	/**
	 * Cette relation permet d'accéder au modèle parent de cette instance.
	 * Elle peut soit être une instance Vehicle ou de User.
	 *
	 * @return MorphTo
	 */
	public function identifiable(): MorphTo
	{
		return $this->morphTo();
	}
}
