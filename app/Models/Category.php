<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['user_id', 'slug', 'title', 'description', 'icon', 'scene', 'accent', 'sort', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'bool', 'sort' => 'int'];
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
