<x-layouts.site :title="__('site.contact').' | PT Safemax Indonesia'"
    :description="__('site.contact_meta')">
    <section aria-labelledby="contact-title" class="bg-neutral-100">
        <div class="contact-layout mx-auto grid items-center gap-10 py-12 sm:py-16 lg:gap-16 lg:py-20">
            <div>
                <div aria-hidden="true" class="mb-5 h-1 max-w-28 bg-brand"></div>
                <h1 id="contact-title" class="text-5xl leading-tight font-bold tracking-tight sm:text-6xl lg:text-7xl">
                    {{ __('site.contact_heading') }} <span class="text-brand">Safemax</span>
                </h1>
                <p class="mt-4 max-w-md leading-relaxed text-neutral-700">{{ __('site.contact_intro') }}</p>

                <div class="mt-9 grid gap-6 sm:grid-cols-2 sm:gap-7">
                    <div class="border-t border-neutral-300 pt-4">
                        <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" class="mb-3 text-brand">
                            <path d="M7 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-3l-5-2-2 2a13 13 0 0 1-7-7l2-2-2-5Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <h2 class="mb-2 text-xl font-semibold">{{ __('site.phone') }}</h2>
                        <ul class="text-neutral-700">
                            @foreach (config('safemax.office.phones') as $number => $label)
                                <li><a href="tel:{{ $number }}" class="inline-block py-1 hover:text-brand hover:underline">{{ $label }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="border-t border-neutral-300 pt-4">
                        <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" class="mb-3 text-brand"
                            stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
                            <rect x="2.5" y="5" width="19" height="14" rx="2" />
                            <path d="m3 6 9 7 9-7" />
                        </svg>
                        <h2 class="mb-2 text-xl font-semibold">{{ __('site.email') }}</h2>
                        <a href="mailto:{{ config('safemax.office.email') }}" class="inline-block py-1 text-neutral-700 hover:text-brand hover:underline">
                            {{ config('safemax.office.email') }}
                        </a>
                    </div>
                    @foreach (['office', 'warehouse'] as $location)
                        <div class="border-t border-neutral-300 pt-4">
                            <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" class="mb-3 text-brand">
                                <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <h2 class="mb-2 text-xl font-semibold">{{ __('site.'.$location) }}</h2>
                            <address class="leading-relaxed not-italic text-neutral-700">
                                {{ config("safemax.{$location}_address") }}
                            </address>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid gap-6">
                @foreach (['office', 'warehouse'] as $location)
                    @php($title = __('site.'.$location))
                    <div class="overflow-hidden border border-neutral-300 bg-white">
                        <iframe
                            title="{{ __($location === 'office' ? 'site.map_title' : 'site.warehouse_map_title') }}"
                            src="{{ config("safemax.{$location}.maps_embed_url") }}"
                            width="560" height="260" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
                            class="block h-64 w-full"
                            allowfullscreen></iframe>
                        <div class="flex flex-wrap items-center justify-between gap-x-3 border-t border-neutral-200 px-4 py-1">
                            <span class="text-sm font-semibold">{{ $title }}</span>
                            <x-site.arrow-link :href="config('safemax.'.$location.'.maps_url')"
                                target="_blank" rel="noopener noreferrer" :label="__('site.open_map_new', ['location' => $title])"
                                class="!px-0 text-brand hover:underline">
                                {{ __('site.open_map') }}
                            </x-site.arrow-link>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layouts.site>
