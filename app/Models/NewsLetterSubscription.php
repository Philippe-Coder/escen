<?php

namespace App\Models;


use MongoDB\Laravel\Eloquent\Model;

class NewsLetterSubscription extends Model
{
	protected $fillable = ['email'];
}
