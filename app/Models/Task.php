<?php

namespace App\Models;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskVisibility;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'description', 'status', 'priority', 'visibility',
        'due_date', 'created_by', 'assigned_to', 'completed_at',
    ];

    protected $attributes = [
        'status' => 'pending',
        'priority' => 'medium',
        'visibility' => 'private',
    ];

    protected $casts = [
        'status' => TaskStatus::class,
        'priority' => TaskPriority::class,
        'visibility' => TaskVisibility::class,
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments()
    {
        return $this->hasMany(TaskAttachment::class)->latest();
    }

    public function activities()
    {
        return $this->hasMany(TaskActivity::class)->latest('id');
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->status !== TaskStatus::Completed && $this->due_date->isPast() && ! $this->due_date->isToday();
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->where('created_by', $user->id)
                ->orWhere('assigned_to', $user->id)
                ->orWhere('visibility', TaskVisibility::Team);
        });
    }
}
