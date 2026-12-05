<x-layouts.app title="New task">
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('tasks.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Back to tasks</a>
        <h1 class="mt-2 mb-6 text-2xl font-semibold text-slate-900">Create task</h1>

        <form method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data" class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            @include('tasks.partials.form', ['task' => null])

            <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('tasks.index') }}" class="rounded-md border border-slate-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Cancel</a>
                <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Create task</button>
            </div>
        </form>
    </div>
</x-layouts.app>
