@php
    $mapQuery = rawurlencode('Green Sedayu Biz Park Cakung Blok GS 8A No.50, RT.7/RW.6, Cakung Tim., Kec. Cakung, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13910');
@endphp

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
                            <li><a href="tel:+622122467888" class="inline-block py-1 hover:text-brand hover:underline">(021) 2246-7888</a></li>
                            <li><a href="tel:+622122469888" class="inline-block py-1 hover:text-brand hover:underline">(021) 2246-9888</a></li>
                        </ul>
                    </div>
                    <div class="border-t border-neutral-300 pt-4">
                        <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" class="mb-3 text-brand">
                            <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"
                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.5" />
                        </svg>
                        <h2 class="mb-2 text-xl font-semibold">{{ __('site.office') }}</h2>
                        <address class="leading-relaxed not-italic text-neutral-700">
                            {{ __('site.office_floor') }}<br>
                            Jl. Raya Cipinang Indah No. 1<br>
                            {{ __('site.office_city') }}
                        </address>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden border border-neutral-300 bg-white">
                <iframe
                    title="{{ __('site.map_title') }}"
                    src="https://maps.google.com/maps?q={{ $mapQuery }}&amp;z=16&amp;output=embed"
                    width="560" height="400" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"
                    class="block h-80 w-full lg:h-100"
                    allowfullscreen></iframe>
                <div class="border-t border-neutral-200 px-4 py-2">
                    <x-site.arrow-link :href="'https://www.google.com/maps/search/?api=1&query='.$mapQuery"
                        target="_blank" rel="noopener noreferrer" :label="__('site.open_map_new')"
                        class="!px-0 text-brand hover:underline">
                        {{ __('site.open_map') }}
                    </x-site.arrow-link>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
