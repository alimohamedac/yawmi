<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Goal extends Model
{
    protected $fillable = ['user_id', 'title', 'scope', 'year', 'month', 'target', 'progress', 'is_done'];

    protected function casts(): array
    {
        return ['target' => 'int', 'progress' => 'int', 'is_done' => 'bool'];
    }
}
