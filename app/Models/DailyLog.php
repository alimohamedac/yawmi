<?php

namespace App\Models;

use App\Models\Concerns\DateOnly;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class DailyLog extends Model
{
    use DateOnly;

    protected $fillable = ['user_id', 'day', 'score', 'tasks_total', 'tasks_done'];

    protected function casts(): array
    {
        return ['score' => 'int'];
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
