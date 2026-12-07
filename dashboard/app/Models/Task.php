<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use App\Models\Concerns\DateOnly;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use DateOnly;

    protected $fillable = ['user_id', 'category_id', 'title', 'notes', 'due_date', 'due_time', 'priority', 'is_done', 'done_at'];

    protected function casts(): array
    {
        return [
            'is_done' => 'bool',
            'done_at' => 'datetime',
            'priority' => 'int',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** فلترة على عمود date مباشرة عشان الفهرس يشتغل (whereDate بيكسر الفهرس) */
    public function scopeDueOn(Builder $query, string $date): Builder
    {
        return $query->where('due_date', $date);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_done', false);
    }

    /** due_date: بيتخزّن يوم بس (Y-m-d) وبيرجع Carbon */
    protected function dueDate(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => $this->asDateOnly($value),
            set: fn ($value) => $this->fromDateOnly($value),
        );
    }
}
