@php
    $gallery = [
        'assembly' => __('site.footer_team'),
        'building' => __('site.footer_building'),
        'technician' => __('site.footer_technician'),
        'inspection' => __('site.footer_inspection'),
        'testing' => __('site.footer_testing'),
    ];
@endphp

<footer id="kontak" class="bg-ink pt-12 text-white">
    <div class="site-container">
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-[3fr_1fr_1fr] sm:grid-rows-2">
            @foreach ($gallery as $image => $alt)
                <img src="{{ asset("images/safemax/{$image}.webp") }}" alt="{{ $alt }}" loading="lazy"
                    @class(['size-full object-cover brightness-75', 'col-span-2 aspect-[2.55] sm:col-span-1 sm:row-span-2' => $loop->first, 'aspect-[1.8] min-h-0' => !$loop->first])>
            @endforeach
        </div>
        <div class="grid gap-9 py-8 md:grid-cols-[1.5fr_1fr_1fr_1.15fr]">
            <div>
                <x-site.brand />
                <p class="my-4 max-w-sm text-sm leading-relaxed text-neutral-300">{{ __('site.footer_intro') }}</p>
                <a href="tel:+622122467888" class="inline-flex min-h-11 items-center gap-3 text-sm hover:underline">
                    <svg aria-hidden="true" class="size-5 shrink-0 text-neutral-300" viewBox="0 0 24 24" fill="none">
                        <path d="M7 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-3l-5-2-2 2a13 13 0 0 1-7-7l2-2-2-5Z"
                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    (021) 2246-7888
                </a>
            </div>
            <address class="text-sm leading-relaxed not-italic text-neutral-300">
                <h2 class="mb-3 text-base font-semibold text-white">{{ __('site.footer_address') }}</h2>
                {{ __('site.office_floor') }}<br>
                Jl. Raya Cipinang Indah No. 1<br>
                {{ __('site.office_city') }}
            </address>
            <nav aria-label="{{ __('site.footer_nav') }}" class="text-sm">
                <h2 class="mb-3 text-base font-semibold">{{ __('site.footer_links') }}</h2>
                <ul class="space-y-2 text-neutral-300">
                    <li><a class="hover:underline" href="{{ route('about') }}">{{ __('site.about') }}</a></li>
                    <li><a class="hover:underline" href="{{ route('services.index') }}">{{ __('site.services') }}</a></li>
                    <li><a class="hover:underline" href="{{ route('projects.show') }}">{{ __('site.projects') }}</a></li>
                    <li><a class="hover:underline" href="{{ route('contact') }}">{{ __('site.contact') }}</a></li>
                </ul>
            </nav>
            <div>
                <h2 class="mb-3 text-base font-semibold">{{ __('site.contact_us') }}</h2>
                <p class="mb-3 text-sm leading-relaxed text-neutral-300">{{ __('site.footer_cta') }}</p>
                <a href="{{ route('contact') }}" class="inline-block border border-white/40 px-3 py-2 text-sm hover:bg-brand">{{ __('site.view_contact') }}</a>
            </div>
        </div>
        <p class="border-t border-white/20 py-5 text-sm text-neutral-300">© {{ now()->year }} PT Safemax Indonesia. {{ __('site.copyright') }}</p>
    </div>
</footer>
