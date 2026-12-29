<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mood extends Model
{
    protected $fillable = ['name', 'description'];

    public function meals(): HasMany
    {
        return $this->hasMany(Meal::class);
    }
}
