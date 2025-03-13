<?php

namespace App\Models;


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
		'admin_id'
	];

	protected $casts = [
		'is_processed' => 'boolean',
	];

	protected $attributes = [
		'updated_at' => null
	];

	protected static function booted(): void
	{
		parent::booted();

		static::creating(fn($message) => $message->created_at = now());
	}

	public function admin(): BelongsTo
	{
		return $this->belongsTo(Admin::class);
	}
}
