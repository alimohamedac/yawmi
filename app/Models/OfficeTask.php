<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مهمة في المكتب (شاشة /office). منفصلة عن App\Models\Task بتاع اللوحة اليومية.
 */
class OfficeTask extends Model
{
    protected $table = 'office_tasks';

    protected $fillable = [
        'title', 'kind', 'role_key', 'source', 'status', 'assignment',
        'worker_id', 'progress', 'duration', 'note', 'done_at',
    ];

    protected $attributes = [
        'kind' => 'agent',
        'source' => 'manual',
        'status' => 'waiting',
        'assignment' => 'auto',
        'progress' => 0,
    ];

    protected function casts(): array
    {
        return [
            'progress' => 'float',
            'duration' => 'int',
            'done_at' => 'datetime',
        ];
    }

    public function worker(): BelongsTo
    {
        return $this->belongsTo(Worker::class);
    }

    /** الشكل اللي الواجهة مستنياه — الـ id دايماً "t{id}" والـ assignee "w{id}" أو null */
    public function toOffice(): array
    {
        return [
            'id' => 't'.$this->id,
            'title' => $this->title,
            'kind' => $this->kind,
            'role_key' => $this->role_key,
            'source' => $this->source,
            'status' => $this->status,
            'assignment' => $this->assignment,
            'assignee' => $this->worker_id ? 'w'.$this->worker_id : null,
            'progress' => (float) $this->progress,
            'duration' => $this->duration,
            'created_at' => $this->created_at?->toIso8601String(),
            'done_at' => $this->done_at?->toIso8601String(),
            'note' => $this->note,
        ];
    }
}
