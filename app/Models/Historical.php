<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\MorphTo;

class Historical extends Model
{
	public $timestamps = false;

	protected $fillable = [
		'user_id',
		'church_name',
		'historical_id', // Code la famille d'impact, département
		'historical_type', // Code la famille d'impact, département
		'historical_name', // Nom du département, famille d'impact ou église
		'historical_code', // Code la famille d'impact, département
		'updated_at',
		'created_at'
	];
	protected $casts = [
		'updated_at' => 'datetime',
		'created_at' => 'datetime',
	];

	public static function leaveDepartment(?Department $department, string $userId): void
	{
		self::changeHistorical($department?->id, Department::class, $userId);
	}

	public static function changeHistorical(
		?string $historicalId,
		string $historicalType,
		string $userId
	): void
	{
		static::query()->whereNull('updated_at')
			->where("historical_id", $historicalId ?? "67ffe606da7df315aa0e85d2")
			->where("historical_type", $historicalType)
			->where("user_id", $userId)
			->update([
				'updated_at' => now(),
			]);
	}

	public static function leaveImpactFamily(?ImpactFamily $impactFamily, string $userId): void
	{
		self::changeHistorical($impactFamily?->id, ImpactFamily::class, $userId);
	}

	public static function leaveChurch(?Church $church, string $userId): void
	{
		self::changeHistorical($church?->id, Church::class, $userId);
	}

	public static function joinDepartment(Department $department, string $userId): void
	{
		self::initiate(
			$userId,
			$department->church->name,
			$department->id,
			Department::class,
			$department->name,
			$department->code
		);
	}

	public static function initiate(
		string  $userId,
		string  $churchName,
		string  $historicalId,
		string  $historicalType,
		string  $historicalName,
		?string $historicalCode,
	): void
	{
		static::query()->create([
			'user_id' => $userId,
			'church_name' => $churchName,
			'historical_id' => $historicalId,
			'historical_type' => $historicalType,
			'historical_name' => $historicalName,
			'historical_code' => $historicalCode,
			'created_at' => now()
		]);
	}

	public static function joinImpactFamily(ImpactFamily $impactFamily, string $userId): void
	{
		self::initiate(
			$userId,
			$impactFamily->church->name,
			$impactFamily->id,
			ImpactFamily::class,
			$impactFamily->name,
			$impactFamily->code
		);
	}

	public static function joinChurch(Church $church, string $userId): void
	{
		self::initiate(
			$userId,
			$church->name,
			$church->id,
			Church::class,
			$church->name,
			$church->code
		);
	}

	public function historicals(): MorphTo
	{
		return $this->morphTo("historicals");
	}

	public static function performChurchChanging(
		?string $oldChurchId,
		string $newChurchId,
		string $userId
	): void
	{
		self::leaveChurch(Church::query()->find($oldChurchId), $userId);
		self::joinChurch(Church::query()->find($newChurchId), $userId);
	}

	public static function performDepartmentChanging(
		?string $oldDepartmentId,
		string $newDepartmentId,
		string $userId
	): void
	{
		self::leaveDepartment(Department::query()->find($oldDepartmentId), $userId);
		self::joinDepartment(Department::query()->find($newDepartmentId), $userId);
	}

	public static function performImpactFamilyChanging(
		string $oldImpactFamilyId,
		string $newImpactFamilyId,
		string $userId
	): void
	{
		self::leaveImpactFamily(ImpactFamily::query()->find($oldImpactFamilyId), $userId);
		self::joinImpactFamily(ImpactFamily::query()->find($newImpactFamilyId), $userId);
	}
}
