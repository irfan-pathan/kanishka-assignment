<?php

namespace App\Policies;

use App\Enums\TaskStatus;
use App\Enums\TaskVisibility;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function before(User $user): ?bool
    {
        return $user->isAdmin() ? true : null;
    }

    public function view(User $user, Task $task): bool
    {
        return $task->created_by === $user->id
            || $task->assigned_to === $user->id
            || $task->visibility === TaskVisibility::Team;
    }

    public function update(User $user, Task $task): bool
    {
        return $task->created_by === $user->id && $task->status !== TaskStatus::Completed;
    }

    public function changeStatus(User $user, Task $task): bool
    {
        return $task->assigned_to === $user->id && $task->status !== TaskStatus::Completed;
    }

    public function delete(User $user, Task $task): bool
    {
        return $task->created_by === $user->id && $task->status === TaskStatus::Pending;
    }

    public function addAttachment(User $user, Task $task): bool
    {
        return ($task->created_by === $user->id || $task->assigned_to === $user->id)
            && $task->status !== TaskStatus::Completed;
    }
}
