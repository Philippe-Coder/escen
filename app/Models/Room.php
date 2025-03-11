<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use MongoDB\Laravel\Eloquent\Model;

/**
 * @property string id
 * @property string name
 */
class Room extends Model
{
    public $timestamps =false;

    protected $fillable = ['name'];

    protected $keyType = "string";

    public  static function booted(): void
    {
        static::addGlobalScope("orderByName", fn(Builder $builder) => $builder->OrderBy('name'));
    }


    public static function firstOrCreate(string $name): Builder|Model|static
    {
        return self::query()->firstOrCreate(['name' => $name]);
    }
}
