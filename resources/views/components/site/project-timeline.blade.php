@props(['projects'])

<ol {{ $attributes->class('border-l border-neutral-400') }}>
    @foreach ($projects as [$year, $title, $description])
        <li class="relative min-h-32 pb-8 pl-11 last:pb-0 sm:pl-14">
            <time datetime="{{ $year }}" class="absolute top-0 left-0 -translate-x-1/2 bg-brand px-3 py-2 text-sm font-semibold text-white shadow-sm">{{ $year }}</time>
            <h3 class="text-lg leading-tight font-bold">{{ __($title) }}</h3>
            <p class="mt-2 max-w-xs text-sm leading-relaxed">{{ __($description) }}</p>
        </li>
    @endforeach
</ol>
