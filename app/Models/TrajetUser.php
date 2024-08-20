<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class TrajetUser extends Pivot
{ 
    protected $fillable = ['user_id', 'trajet_id', 'status'];
    public $timestamp = false;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }
}
