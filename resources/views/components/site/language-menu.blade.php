<div data-site-dropdown data-click-only class="relative ml-auto">
    <button type="button" data-site-dropdown-toggle aria-controls="language-menu" aria-expanded="false"
        aria-label="{{ __('site.language') }}: {{ strtoupper(app()->getLocale()) }}"
        class="group inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-md px-3 text-sm font-semibold transition-colors hover:bg-neutral-100 focus-visible:outline-2 focus-visible:outline-brand">
        {{ strtoupper(app()->getLocale()) }}
        <svg aria-hidden="true" viewBox="0 0 16 16" width="16" height="16" fill="none"
            class="transition-transform duration-200 group-aria-expanded:rotate-180 motion-reduce:transition-none">
            <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>

    <ul id="language-menu" data-site-dropdown-panel hidden class="language-menu absolute top-full right-0 z-10 mt-1 w-44 rounded-lg border border-neutral-200 bg-white p-1.5 shadow-lg">
        @foreach (['id' => 'Bahasa Indonesia', 'en' => 'English'] as $locale => $language)
            <li>
                <a href="{{ request()->fullUrlWithQuery(['lang' => $locale]) }}" lang="{{ $locale }}" hreflang="{{ $locale }}"
                    @if (app()->isLocale($locale)) aria-current="true" @endif
                    class="block rounded-md px-3 py-2.5 text-sm transition-colors hover:bg-neutral-100 focus-visible:outline-2 focus-visible:outline-brand aria-[current=true]:font-semibold aria-[current=true]:text-brand">{{ $language }}</a>
            </li>
        @endforeach
    </ul>
</div>
