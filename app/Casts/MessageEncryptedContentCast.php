<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Throwable;

class MessageEncryptedContentCast implements CastsAttributes
{

	public function get(Model $model, string $key, mixed $value, array $attributes): string
	{
		try {
			$decryptedValue = Crypt::decrypt($value);
		} catch (Throwable) {
			return "";
		}
		return $decryptedValue ?? "";
	}

	public function set(Model $model, string $key, mixed $value, array $attributes): string
	{
		return Crypt::encrypt($value);
	}
}
