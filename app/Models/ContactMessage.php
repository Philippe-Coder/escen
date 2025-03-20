<?php

namespace App\Models;


use App\Enums\ContactMessageMailStatusEnum;
use App\Models\Scopes\UserChurchDataOnly;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\BelongsTo;

class ContactMessage extends Model
{

	public $timestamps = false;

	protected $fillable = [
		'name',
		'email',
		'subject',
		'message',
		'admin_id',
		'department_id',
		'church_id',
		'impact_family_id',
		'updated_at',
		'mail_status',
		"answer_subject",
		"answer"
	];

	protected $casts = [
		'is_processed' => 'boolean',
	];

	protected $attributes = [
		'updated_at' => null,
		'mail_status' => ContactMessageMailStatusEnum::PENDING
	];

	protected static function booted(): void
	{
		parent::booted();

		static::creating(fn($message) => $message->created_at = now());
	}

	public function admin(): BelongsTo
	{
		return $this->belongsTo(Admin::class)->withoutGlobalScope(UserChurchDataOnly::class);
	}

	public function department(): BelongsTo
	{
		return $this->belongsTo(Department::class)->withoutGlobalScope(UserChurchDataOnly::class);
	}

	public function impactFamily(): BelongsTo
	{
		return $this->belongsTo(ImpactFamily::class)->withoutGlobalScope(UserChurchDataOnly::class);
	}

	public function church(): BelongsTo
	{
		return $this->belongsTo(Church::class)->withoutGlobalScope(UserChurchDataOnly::class);
	}
}
