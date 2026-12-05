<x-layouts.app title="Edit task">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('tasks.show', $task) }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to task</a>
        <div class="mt-2 mb-6 flex items-center gap-3">
            <h1 class="text-2xl font-semibold text-slate-900">Edit task #{{ $task->id }}</h1>
            <x-status-badge :status="$task->status" />
        </div>

        <form method="POST" action="{{ route('tasks.update', $task) }}" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')
            @include('tasks.partials.form')

            <p class="mt-5 text-xs text-slate-500">Status and images are managed from the task details page.</p>

            <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('tasks.show', $task) }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Save changes</button>
            </div>
        </form>
    </div>
</x-layouts.app>
