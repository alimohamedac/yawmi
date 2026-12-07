<?php

namespace App\Models;

use App\Models\Concerns\DateOnly;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class ChecklistItem extends Model
{
    use DateOnly;

    protected $fillable = ['user_id', 'day', 'label', 'position', 'is_done', 'done_at'];

    protected function casts(): array
    {
        return ['is_done' => 'bool', 'done_at' => 'datetime'];
    }

    /** day: بيتخزّن يوم بس (Y-m-d) وبيرجع Carbon */
    protected function day(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->asDateOnly($value),
            set: fn ($value) => $this->fromDateOnly($value),
        );
    }
}
