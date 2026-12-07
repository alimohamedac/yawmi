<?php

namespace App\Models;

use App\Models\Concerns\DateOnly;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoutineCheck extends Model
{
    use DateOnly;

    protected $fillable = ['routine_id', 'day', 'is_done'];

    protected function casts(): array
    {
        return ['is_done' => 'bool'];
    }

    public function routine(): BelongsTo
    {
        return $this->belongsTo(Routine::class);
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
