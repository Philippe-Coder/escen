<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasUuids;

    
    public $timestamps =false;
    
    protected $fillable = ['name'];

    protected $primaryKey = "uuid";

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
