<?php

namespace App\Models;

use App\Enums\{PaperEnum, PaperValidationStatutEnum, TypeVehicleEnum, VehicleValidationStatutEnum};
use App\Traits\CountsRelationships;
use App\Traits\Routing\{FillDeletedModelColumnsTrait, GenerateUniqueSlugTrait};
use Illuminate\Database\Eloquent\{Casts\Attribute, Collection, SoftDeletes};
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany, MorphMany, MorphOne};
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property User $user
 * @property Collection<array-key, Trajet> $trajets
 * @property Collection<array-key, Paper> $papers
 * @property Paper $tvm
 * @property Paper $assurance
 * @property Image $image
 * @property Paper $visiteTechnique
 * @property Paper $carteGrise
 * @property TypeVehicleEnum $type
 * @property string $fullInformations
 * @property InsuranceCompany $insuranceCompany
 */
class Vehicle extends Model
{

	use GenerateUniqueSlugTrait, FillDeletedModelColumnsTrait, CountsRelationships;

	private const PAPERS_POLYMORPHIC_RELATION_DATA = [Paper::class, 'identifiable'];

	public static array $deletableColumns = [
		'brand',
		'model',
		'immatriculation',
	];

	protected $guarded = ['id', 'slug', 'created_at', 'updated_at'];

	protected $casts = [
		'type' => TypeVehicleEnum::class,
		'validated_at' => 'datetime',
		'places' => 'integer',
		'status' => VehicleValidationStatutEnum::class
	];

	protected $with = [
		'image'
	];

	protected static function booted(): void
	{
//		self::addGlobalScope('fromMyChurch', function (Builder $builder) {
//			$builder->whereRelation('user', function (Builder $builder) {
//				$builder->when(
//					!request()->wantsJson(),
//					fn(Builder $builder) => $builder->where('church_id', request()->user()->church_id)
//				);
//			});
//		});
	}

	public function user(): BelongsTo
	{
		return $this->belongsTo(User::class);
	}

	public function getImage(): Model|Image|null
	{
		return $this->image()->first();
	}

	public function image(): MorphOne
	{
		return $this->morphOne(Image::class, 'imageable');
	}

	public function trajets(): HasMany
	{
		return $this->hasMany(Trajet::class);
	}

	public function tvm(): MorphOne
	{
		return $this->morphOne(...self::PAPERS_POLYMORPHIC_RELATION_DATA)
			->where('type', PaperEnum::TVM);
	}

	public function carteGrise(): MorphOne
	{
		return $this->morphOne(...self::PAPERS_POLYMORPHIC_RELATION_DATA)
			->where('type', PaperEnum::CARTE_GRISE);
	}

	public function company(): BelongsTo
	{
		return $this->insuranceCompany();
	}

	public function insuranceCompany(): BelongsTo
	{
		return $this->belongsTo(InsuranceCompany::class);
	}

	public function getVisiteTechniqueColor(): string
	{
		if ($this->visiteTechnique()->doesntExist()) {
			return "";
		}

		if (!today()->isBefore($this->visiteTechnique->expiration_date)) {
			$color = "text-danger";
		} // Is la pièce est valide, mais qu'il lui reste moins de 2 semaines
		elseif (today()->diffInWeeks($this->visiteTechnique->expiration_date) <= 2) {
			$color = "text-warning";
		} else {
			$color = "text-success";
		}

		return $color;
	}

	public function visiteTechnique(): MorphOne
	{
		return $this->morphOne(...self::PAPERS_POLYMORPHIC_RELATION_DATA)
			->where('type', PaperEnum::VISITE_TECHNIQUE);
	}

	public function getAssuranceColor(): string
	{
		if ($this->assurance()->doesntExist()) {
			return '';
		}

		if (!today()->isBefore($this->assurance->expiration_date)) {
			$color = "text-danger";
		} // Si l'assurance est valide, mais qu'il lui reste moins de 2 semaines
		elseif (today()->diffInWeeks($this->assurance->expiration_date) <= 2) {
			$color = "text-warning";
		} else {
			$color = "text-success";
		}

		return $color;
	}

	public function assurance(): MorphOne
	{
		return $this->morphOne(...self::PAPERS_POLYMORPHIC_RELATION_DATA)
			->where('type', PaperEnum::ASSURANCE);
	}

	public function fullInformations(): Attribute
	{
		return Attribute::get(fn() => "$this->brand $this->model ($this->immatriculation)"
		);
	}

	/**
	 * Vérifie suivant le type de véhicule, s'il dispose des pièces nécessaires à mise à disposition aux trajets
	 * @return bool
	 */
	public function hasAllRequiredValidPapers(): bool
	{
		$requiredPapers = match ($this->type) {
			TypeVehicleEnum::MOTO, TypeVehicleEnum::TRICYCLE => [
				PaperEnum::VISITE_TECHNIQUE,
			],
			TypeVehicleEnum::VOITURE, TypeVehicleEnum::BUS => [
				PaperEnum::VISITE_TECHNIQUE,
				PaperEnum::ASSURANCE,
				PaperEnum::TVM,
				PaperEnum::CARTE_GRISE,
			],
			default => [],
		};

		return collect($requiredPapers)->every(function ($type) {
			return $this->papers()
				->where('type', $type)
				->where('status', PaperValidationStatutEnum::ACCEPTED)
				->exists();
		});
	}

	public function papers(): MorphMany
	{
		return $this->morphMany(...self::PAPERS_POLYMORPHIC_RELATION_DATA);
	}

}
