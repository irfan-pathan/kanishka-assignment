<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Model;

class TaskActivity extends Model
{
    const UPDATED_AT = null;

    protected $fillable = ['task_id', 'user_id', 'action', 'old_value', 'new_value'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function description(): string
    {
        $old = TaskStatus::tryFrom((string) $this->old_value)?->label() ?? $this->old_value;
        $new = TaskStatus::tryFrom((string) $this->new_value)?->label() ?? $this->new_value;

        return match ($this->action) {
            'created' => 'created the task',
            'updated' => 'updated the task',
            'status_changed' => "changed status from {$old} to {$new}",
            'assigned' => $new ? "assigned the task to {$new}" : 'unassigned the task',
            'attachment_added' => "attached {$new}",
            default => $this->action,
        };
    }
}
