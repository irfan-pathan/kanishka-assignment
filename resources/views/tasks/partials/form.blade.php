@php
    $input = 'mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none';
@endphp

<div class="space-y-5">
    <div>
        <label for="title" class="block text-sm font-medium text-slate-700">Title *</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $task?->title) }}" class="{{ $input }}">
        <x-field-error name="title" />
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
        <textarea id="description" name="description" rows="5" class="{{ $input }}">{{ old('description', $task?->description) }}</textarea>
        <x-field-error name="description" />
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <div>
            <label for="priority" class="block text-sm font-medium text-slate-700">Priority *</label>
            <select id="priority" name="priority" class="{{ $input }}">
                @foreach (App\Enums\TaskPriority::cases() as $priority)
                    <option value="{{ $priority->value }}" @selected(old('priority', $task?->priority->value ?? 'medium') === $priority->value)>{{ $priority->label() }}</option>
                @endforeach
            </select>
            <x-field-error name="priority" />
        </div>

        <div>
            <label for="due_date" class="block text-sm font-medium text-slate-700">Due date</label>
            <input id="due_date" name="due_date" type="date" value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}" class="{{ $input }}">
            <x-field-error name="due_date" />
        </div>

        <div>
            <label for="visibility" class="block text-sm font-medium text-slate-700">Visibility *</label>
            <select id="visibility" name="visibility" class="{{ $input }}">
                @foreach (App\Enums\TaskVisibility::cases() as $visibility)
                    <option value="{{ $visibility->value }}" @selected(old('visibility', $task?->visibility->value ?? 'private') === $visibility->value)>{{ $visibility->label() }}</option>
                @endforeach
            </select>
            <x-field-error name="visibility" />
        </div>

        @if (auth()->user()->isAdmin())
            <div>
                <label for="assigned_to" class="block text-sm font-medium text-slate-700">Assign to</label>
                <select id="assigned_to" name="assigned_to" class="{{ $input }}">
                    <option value="">Unassigned</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}" @selected(old('assigned_to', $task?->assigned_to) == $employee->id)>{{ $employee->name }}</option>
                    @endforeach
                </select>
                <x-field-error name="assigned_to" />
            </div>
        @endif
    </div>

    @if (! $task)
        <div>
            <label for="attachments" class="block text-sm font-medium text-slate-700">Images</label>
            <input id="attachments" name="attachments[]" type="file" multiple accept="image/*" class="mt-1 block w-full text-sm">
            <p class="mt-1 text-xs text-slate-500">Up to 5 images (jpg, png, gif, webp), max 5 MB each.</p>
            <x-field-error name="attachments" />
            <x-field-error name="attachments.*" />
        </div>
    @endif
</div>
