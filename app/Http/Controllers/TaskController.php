<?php

namespace App\Http\Controllers;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskVisibility;
use App\Enums\UserRole;
use App\Models\Task;
use App\Models\TaskAttachment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $tasks = Task::visibleTo($user)
            ->with(['assignee', 'creator'])
            ->withCount('attachments')
            ->when($request->search, fn($query, $search) => $query->where('title', 'like', "%{$search}%"))
            ->when($request->status, fn($query, $status) => $query->where('status', $status))
            ->when($request->priority, fn($query, $priority) => $query->where('priority', $priority))
            ->when($request->assignee, fn($query, $assignee) => $query->where('assigned_to', $assignee))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Task::visibleTo($user)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $employees = User::where('role', UserRole::Employee)->where('is_active', true)->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'counts', 'employees'));
    }

    public function create()
    {
        $employees = User::where('role', UserRole::Employee)->where('is_active', true)->orderBy('name')->get();
        return view('tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:10000',
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'visibility' => ['required', Rule::enum(TaskVisibility::class)],
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'due_date' => 'nullable|date|after_or_equal:today',
        ];

        if ($request->user()->isAdmin()) {
            $rules['assigned_to'] = [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'employee')->where('is_active', true),
            ];
        }

        $data = $request->validate($rules);

        $user = $request->user();

        $task = new Task($data);
        $task->created_by = $user->id;
        $task->assigned_to = $user->isAdmin() ? ($data['assigned_to'] ?? null) : $user->id;
        $task->save();

        $this->log($task, 'created');
        $this->saveAttachments($request, $task);

        return redirect()->route('tasks.show', $task)->with('success', 'Task created.');
    }

    public function show(Request $request, Task $task)
    {
        Gate::authorize('view', $task);

        $task->load(['creator', 'assignee', 'attachments.uploader', 'activities.user']);

        $statusOptions = $task->status->allowedTransitionsFor($request->user()->isAdmin());

        return view('tasks.show', compact('task', 'statusOptions'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        $employees = User::where('role', UserRole::Employee)->where('is_active', true)->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'employees'));
    }

    public function update(Request $request, Task $task)
    {
        Gate::authorize('update', $task);

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:10000',
            'priority' => ['required', Rule::enum(TaskPriority::class)],
            'visibility' => ['required', Rule::enum(TaskVisibility::class)],
            'due_date' => 'nullable|date',
        ];

        if ($request->user()->isAdmin()) {
            $rules['assigned_to'] = [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'employee')->where('is_active', true),
            ];
        }

        $data = $request->validate($rules);

        $oldAssignee = $task->assignee?->name;

        $task->fill($data)->save();
        $this->log($task, 'updated');

        if ($task->wasChanged('assigned_to')) {
            $this->log($task, 'assigned', $oldAssignee, $task->fresh()->assignee?->name);
        }

        return redirect()->route('tasks.show', $task)->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        Gate::authorize('changeStatus', $task);

        $request->validate(['status' => ['required', Rule::enum(TaskStatus::class)]]);

        $newStatus = TaskStatus::from($request->status);
        $allowed = $task->status->allowedTransitionsFor($request->user()->isAdmin());

        if (! in_array($newStatus, $allowed, true)) {
            return back()->withErrors(['status' => "You can't move this task to {$newStatus->label()}."]);
        }

        if (! $task->assigned_to && $newStatus !== TaskStatus::Pending) {
            return back()->withErrors(['status' => 'Assign the task to someone before starting it.']);
        }

        $oldStatus = $task->status;

        $task->status = $newStatus;
        $task->completed_at = $newStatus === TaskStatus::Completed ? now() : null;
        $task->save();

        $this->log($task, 'status_changed', $oldStatus->value, $newStatus->value);

        return back()->with('success', 'Status updated.');
    }

    public function addAttachments(Request $request, Task $task)
    {
        Gate::authorize('addAttachment', $task);

        $request->validate([
            'attachments' => 'required|array|max:5',
            'attachments.*' => 'image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        ]);

        $this->saveAttachments($request, $task);

        return back()->with('success', 'Images uploaded.');
    }

    public function showAttachment(Task $task, TaskAttachment $attachment)
    {
        Gate::authorize('view', $task);

        return Storage::response($attachment->path, $attachment->original_name, [
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function saveAttachments(Request $request, Task $task): void
    {
        foreach ($request->file('attachments', []) as $file) {
            $task->attachments()->create([
                'uploaded_by' => $request->user()->id,
                'path' => $file->store("task-attachments/{$task->id}"),
                'original_name' => $file->getClientOriginalName(),
            ]);

            $this->log($task, 'attachment_added', null, $file->getClientOriginalName());
        }
    }

    private function log(Task $task, string $action, ?string $oldValue = null, ?string $newValue = null): void
    {
        $task->activities()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'old_value' => $oldValue,
            'new_value' => $newValue,
        ]);
    }
}
