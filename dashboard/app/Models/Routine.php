<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Routine extends Model
{
    protected $fillable = ['user_id', 'name', 'slot', 'position', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'bool'];
    }

    public function checks(): HasMany
    {
        return $this->hasMany(RoutineCheck::class);
    }
}
