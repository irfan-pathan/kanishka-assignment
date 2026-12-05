<x-layouts.app title="Tasks">
    @php
        $input = 'rounded-md border border-slate-300 bg-white px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none';
    @endphp

    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-slate-900">{{ auth()->user()->isAdmin() ? 'All tasks' : 'My tasks' }}</h1>
        <a href="{{ route('tasks.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">+ New task</a>
    </div>

    <div class="mb-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach (App\Enums\TaskStatus::cases() as $status)
            <a href="{{ route('tasks.index', ['status' => $status->value]) }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm hover:border-indigo-300">
                <div class="text-xs font-medium text-slate-500 uppercase">{{ $status->label() }}</div>
                <div class="mt-1 text-2xl font-semibold text-slate-900">{{ $counts[$status->value] ?? 0 }}</div>
            </a>
        @endforeach
    </div>

    <form method="GET" action="{{ route('tasks.index') }}" class="mb-4 flex flex-wrap gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <input name="search" type="search" value="{{ request('search') }}" placeholder="Search title..." class="{{ $input }} min-w-48 flex-1">

        <select name="status" class="{{ $input }}">
            <option value="">All statuses</option>
            @foreach (App\Enums\TaskStatus::cases() as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>

        <select name="priority" class="{{ $input }}">
            <option value="">All priorities</option>
            @foreach (App\Enums\TaskPriority::cases() as $priority)
                <option value="{{ $priority->value }}" @selected(request('priority') === $priority->value)>{{ $priority->label() }}</option>
            @endforeach
        </select>

        @if (auth()->user()->isAdmin())
            <select name="assignee" class="{{ $input }}">
                <option value="">All employees</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected(request('assignee') == $employee->id)>{{ $employee->name }}</option>
                @endforeach
            </select>
        @endif

        <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Filter</button>
        <a href="{{ route('tasks.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Reset</a>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-medium text-slate-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Task</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Priority</th>
                    <th class="px-4 py-3">Assignee</th>
                    <th class="px-4 py-3">Due date</th>
                    <th class="px-4 py-3">Created by</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($tasks as $task)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('tasks.show', $task) }}" class="font-medium text-slate-900 hover:text-indigo-600">
                                <span class="text-slate-400">#{{ $task->id }}</span> {{ $task->title }}
                            </a>
                            <div class="mt-0.5 text-xs text-slate-500">
                                {{ $task->visibility->value === 'team' ? 'Team' : 'Private' }}
                                @if ($task->attachments_count)
                                    · {{ $task->attachments_count }} image(s)
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-3"><x-status-badge :status="$task->status" /></td>
                        <td class="px-4 py-3"><x-priority-badge :priority="$task->priority" /></td>
                        <td class="px-4 py-3"><x-assignee :user="$task->assignee" /></td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            @if ($task->due_date)
                                <span class="{{ $task->isOverdue() ? 'font-medium text-red-600' : '' }}">{{ $task->due_date->format('d M Y') }}</span>
                                @if ($task->isOverdue())
                                    <div class="text-xs text-red-500">Overdue</div>
                                @endif
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $task->creator->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-10 text-center text-slate-500">No tasks found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $tasks->links() }}</div>
</x-layouts.app>
