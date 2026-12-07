<?php

namespace App\Models;

use App\Models\Concerns\DateOnly;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class DayBlock extends Model
{
    use DateOnly;

    protected $fillable = ['user_id', 'day', 'start_minute', 'end_minute', 'label', 'kind'];

    protected function casts(): array
    {
        return ['start_minute' => 'int', 'end_minute' => 'int'];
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
