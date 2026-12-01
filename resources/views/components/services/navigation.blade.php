@props(['services', 'active'])

<aside class="min-w-0">
    <nav aria-label="{{ __('site.service_navigation') }}" class="lg:sticky lg:top-4">
        <p class="mb-3 text-sm font-bold uppercase">{{ __('site.services') }}</p>
        <ul class="grid gap-2 sm:grid-cols-2 lg:grid-cols-1">
            @foreach ($services as [$slug, $title])
                <li>
                    <a href="{{ route('services.show', $slug) }}" @if ($active === $slug) aria-current="page" @endif
                        class="block border-r-4 border-transparent bg-neutral-100 px-3 py-2 text-sm leading-snug text-neutral-600 hover:text-brand aria-[current=page]:border-brand aria-[current=page]:font-semibold aria-[current=page]:text-ink">
                        {{ __($title) }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</aside>
