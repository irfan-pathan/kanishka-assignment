<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <div class="flex items-center gap-6">
                <a href="{{ route('tasks.index') }}" class="flex items-center gap-2 font-semibold text-slate-900">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-indigo-600 text-sm text-white">TF</span>
                    {{ config('app.name') }}
                </a>
                <nav class="hidden gap-1 text-sm sm:flex">
                    <a href="{{ route('tasks.index') }}"
                       class="rounded-md px-3 py-1.5 {{ request()->routeIs('tasks.index') ? 'bg-slate-100 font-medium text-slate-900' : 'text-slate-600 hover:text-slate-900' }}">Tasks</a>
                    <a href="{{ route('tasks.create') }}"
                       class="rounded-md px-3 py-1.5 {{ request()->routeIs('tasks.create') ? 'bg-slate-100 font-medium text-slate-900' : 'text-slate-600 hover:text-slate-900' }}">New task</a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right text-sm leading-tight">
                    <div class="font-medium text-slate-900">{{ auth()->user()->name }}</div>
                    <div class="text-xs {{ auth()->user()->isAdmin() ? 'text-indigo-600' : 'text-slate-500' }}">{{ auth()->user()->role->label() }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded-md border border-slate-300 px-3 py-1.5 text-sm text-slate-700 hover:bg-slate-50">Log out</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                <p class="font-medium">Please fix the following:</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
