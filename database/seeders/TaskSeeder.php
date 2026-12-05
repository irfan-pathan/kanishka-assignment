<?php

namespace Database\Seeders;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskVisibility;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->firstOrFail();
        $priya = User::where('email', 'priya@gmail.com')->firstOrFail();
        $arjun = User::where('email', 'arjun@gmail.com')->firstOrFail();
        $sneha = User::where('email', 'sneha@gmail.com')->firstOrFail();

        $rows = [
            ['Set up CI pipeline for the billing service', $admin, $priya, TaskStatus::InProgress, TaskPriority::High, TaskVisibility::Team, 3],
            ['Fix invoice PDF rounding issue', $admin, $arjun, TaskStatus::Testing, TaskPriority::Urgent, TaskVisibility::Private, 1],
            ['Prepare Q4 client onboarding checklist', $admin, $sneha, TaskStatus::Pending, TaskPriority::Medium, TaskVisibility::Team, 10],
            ['Migrate legacy user avatars to S3', $admin, $priya, TaskStatus::Completed, TaskPriority::Low, TaskVisibility::Private, -4],
            ['Update API rate-limit documentation', $admin, $arjun, TaskStatus::Pending, TaskPriority::Low, TaskVisibility::Team, -2],
            ['Design new dashboard widgets', $admin, null, TaskStatus::Pending, TaskPriority::Medium, TaskVisibility::Team, 14],
            ['Investigate slow report query', $admin, null, TaskStatus::Pending, TaskPriority::High, TaskVisibility::Private, null],
            ['Write unit tests for payment module', $priya, $priya, TaskStatus::InProgress, TaskPriority::Medium, TaskVisibility::Private, 5],
            ['Refactor notification service', $priya, $priya, TaskStatus::Pending, TaskPriority::Low, TaskVisibility::Private, 20],
            ['Review mobile app crash logs', $arjun, $arjun, TaskStatus::Testing, TaskPriority::High, TaskVisibility::Private, 2],
            ['Personal: renew SSL certificate reminder', $sneha, $sneha, TaskStatus::Pending, TaskPriority::Urgent, TaskVisibility::Private, 7],
            ['Clean up unused feature flags', $sneha, $sneha, TaskStatus::Completed, TaskPriority::Low, TaskVisibility::Team, -10],
        ];

        foreach ($rows as [$title, $creator, $assignee, $status, $priority, $visibility, $due]) {
            $task = Task::factory()->createdBy($creator)->status($status)->create([
                'title' => $title,
                'description' => fake()->paragraphs(2, true),
                'priority' => $priority,
                'visibility' => $visibility,
                'assigned_to' => $assignee?->id,
                'due_date' => $due === null ? null : today()->addDays($due),
            ]);

            $task->activities()->create(['user_id' => $creator->id, 'action' => 'created']);

            if ($assignee && $assignee->isNot($creator)) {
                $task->activities()->create([
                    'user_id' => $admin->id, 'action' => 'assigned', 'new_value' => $assignee->name,
                ]);
            }

            if ($status !== TaskStatus::Pending) {
                $task->activities()->create([
                    'user_id' => $assignee?->id ?? $admin->id,
                    'action' => 'status_changed',
                    'old_value' => TaskStatus::Pending->value,
                    'new_value' => $status->value,
                ]);
            }
        }
    }
}
