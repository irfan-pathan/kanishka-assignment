@props(['user' => null])
@if ($user)
    <span {{ $attributes->class('inline-flex items-center gap-2') }}>
        <span class="grid h-6 w-6 shrink-0 place-items-center rounded-full bg-indigo-100 text-[10px] font-semibold text-indigo-700">
            {{ collect(explode(' ', $user->name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode('') }}
        </span>
        <span class="truncate">{{ $user->name }}</span>
    </span>
@else
    <span {{ $attributes->class('text-sm italic text-slate-400') }}>Unassigned</span>
@endif
