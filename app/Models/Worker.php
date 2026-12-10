<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** موظف في المكتب (شاشة /office) */
class Worker extends Model
{
    protected $fillable = [
        'name', 'role', 'role_key', 'desk_index',
        'shirt', 'pants', 'skin', 'hair', 'idle_line', 'work_line',
    ];

    protected function casts(): array
    {
        return ['desk_index' => 'int'];
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(OfficeTask::class);
    }

    /** الشكل اللي الواجهة مستنياه — الـ id دايماً "w{id}" */
    public function toOffice(): array
    {
        return [
            'id' => 'w'.$this->id,
            'name' => $this->name,
            'role' => $this->role,
            'role_key' => $this->role_key,
            'desk_index' => $this->desk_index,
            'shirt' => $this->shirt,
            'pants' => $this->pants,
            'skin' => $this->skin,
            'hair' => $this->hair,
            'idle_line' => $this->idle_line,
            'work_line' => $this->work_line,
        ];
    }
}
