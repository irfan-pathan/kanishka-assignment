<x-layouts.app :title="$task->title">
    @php
        $steps = App\Enums\TaskStatus::cases();
        $current = array_search($task->status, $steps);
        $user = auth()->user();
    @endphp

    <a href="{{ route('tasks.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to tasks</a>

    <div class="mt-2 mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <x-status-badge :status="$task->status" />
                <x-priority-badge :priority="$task->priority" />
                <span class="text-xs text-slate-500">{{ $task->visibility->value === 'team' ? 'Team' : 'Private' }}</span>
                @if ($task->isOverdue())
                    <span class="rounded-md bg-red-50 px-2 py-0.5 text-xs font-medium text-red-700">Overdue</span>
                @endif
            </div>
            <h1 class="mt-2 text-2xl font-semibold text-slate-900"><span class="text-slate-400">#{{ $task->id }}</span> {{ $task->title }}</h1>
        </div>

        <div class="flex gap-2">
            @can('update', $task)
                <a href="{{ route('tasks.edit', $task) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Edit</a>
            @endcan
            @can('delete', $task)
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-md border border-red-200 bg-white px-4 py-2 text-sm text-red-600 hover:bg-red-50">Delete</button>
                </form>
            @endcan
        </div>
    </div>

    {{-- status progress --}}
    <ol class="mb-6 grid grid-cols-4 gap-2 text-center text-sm font-medium">
        @foreach ($steps as $i => $step)
            <li @class([
                'rounded-lg border px-3 py-2',
                'border-emerald-200 bg-emerald-50 text-emerald-700' => $i < $current,
                'border-indigo-500 bg-indigo-600 text-white' => $i === $current,
                'border-slate-200 bg-white text-slate-400' => $i > $current,
            ])>{{ $step->label() }}</li>
        @endforeach
    </ol>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-3 text-sm font-semibold text-slate-500 uppercase">Description</h2>
                <p class="text-sm whitespace-pre-line text-slate-700">{{ $task->description ?: 'No description.' }}</p>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-sm font-semibold text-slate-500 uppercase">Images ({{ $task->attachments->count() }})</h2>

                @if ($task->attachments->isEmpty())
                    <p class="text-sm text-slate-400">No images attached.</p>
                @endif

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                    @foreach ($task->attachments as $attachment)
                        <div class="overflow-hidden rounded-lg border border-slate-200">
                            <a href="{{ route('tasks.attachments.show', [$task, $attachment]) }}" target="_blank">
                                <img src="{{ route('tasks.attachments.show', [$task, $attachment]) }}" alt="{{ $attachment->original_name }}" class="aspect-video w-full bg-slate-100 object-cover">
                            </a>
                            <div class="p-2 text-xs">
                                <p class="truncate font-medium text-slate-700">{{ $attachment->original_name }}</p>
                                <p class="text-slate-500">by {{ $attachment->uploader->name }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                @can('addAttachment', $task)
                    <form method="POST" action="{{ route('tasks.attachments.store', $task) }}" enctype="multipart/form-data" class="mt-5 border-t border-slate-100 pt-5">
                        @csrf
                        <div class="flex flex-wrap items-center gap-3">
                            <input name="attachments[]" type="file" multiple required accept="image/*" class="text-sm">
                            <button type="submit" class="rounded-md bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900">Upload</button>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">Up to 5 images (jpg, png, gif, webp), max 5 MB each.</p>
                        <x-field-error name="attachments" />
                        <x-field-error name="attachments.*" />
                    </form>
                @endcan
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-sm font-semibold text-slate-500 uppercase">Activity</h2>
                <ul class="space-y-3 text-sm">
                    @foreach ($task->activities as $activity)
                        <li>
                            <span class="font-medium text-slate-800">{{ $activity->user?->name }}</span>
                            <span class="text-slate-600">{{ $activity->description() }}</span>
                            <span class="text-xs text-slate-400">· {{ $activity->created_at->diffForHumans() }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 text-sm font-semibold text-slate-500 uppercase">Status</h2>
                <x-status-badge :status="$task->status" />

                @can('changeStatus', $task)
                    @if ($statusOptions)
                        <form method="POST" action="{{ route('tasks.status', $task) }}" class="mt-4 flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="block w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                @foreach ($statusOptions as $option)
                                    <option value="{{ $option->value }}">{{ $option->label() }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-medium text-white hover:bg-indigo-700">Update</button>
                        </form>
                        <x-field-error name="status" />
                    @endif
                @endcan
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 text-sm font-semibold text-slate-500 uppercase">Details</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Assigned to</dt>
                        <dd><x-assignee :user="$task->assignee" /></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Created by</dt>
                        <dd>{{ $task->creator->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Due date</dt>
                        <dd class="{{ $task->isOverdue() ? 'text-red-600' : '' }}">{{ $task->due_date?->format('d M Y') ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Created</dt>
                        <dd>{{ $task->created_at->format('d M Y, H:i') }}</dd>
                    </div>
                    @if ($task->completed_at)
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Completed</dt>
                            <dd>{{ $task->completed_at->format('d M Y, H:i') }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($user->isAdmin())
                    <a href="{{ route('tasks.edit', $task) }}" class="mt-4 inline-block text-sm text-indigo-600 hover:underline">Change assignee</a>
                @endif
            </section>
        </aside>
    </div>
</x-layouts.app>
