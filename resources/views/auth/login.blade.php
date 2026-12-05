<x-layouts.guest title="Log in">
    <div class="w-full max-w-sm">
        <div class="mb-6 flex flex-col items-center gap-2">
            <span class="grid h-11 w-11 place-items-center rounded-xl bg-indigo-600 font-semibold text-white">TF</span>
            <h1 class="text-xl font-semibold text-slate-900">Sign in to {{ config('app.name') }}</h1>
            <p class="text-sm text-slate-500">Task management for administrators and employees</p>
        </div>

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none @error('email') border-red-400 @enderror">
                <x-field-error name="email" />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 focus:outline-none">
                <x-field-error name="password" />
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-600">
                Remember me
            </label>

            <button type="submit" class="w-full rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 focus:ring-2 focus:ring-indigo-300 focus:outline-none">
                Log in
            </button>
        </form>

        @env('local')
            <div class="mt-4 rounded-lg border border-dashed border-slate-300 bg-white p-4 text-xs text-slate-600">
               
            </div>
        @endenv
    </div>
</x-layouts.guest>
