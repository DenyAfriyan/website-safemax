@php
    $gallery = [
        'assembly.webp' => __('site.footer_team'),
        config('safemax.home_images.footer') => __('site.footer_lift'),
        'technician.webp' => __('site.footer_technician'),
        'inspection.webp' => __('site.footer_inspection'),
        'testing.webp' => __('site.footer_testing'),
    ];
@endphp

<footer id="kontak" class="bg-ink pt-12 text-white">
    <div class="site-container">
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-[3fr_1fr_1fr] sm:grid-rows-2">
            @foreach ($gallery as $image => $alt)
                <img src="{{ asset("images/safemax/{$image}") }}" alt="{{ $alt }}" loading="lazy"
                    @class(['size-full object-cover brightness-75', 'col-span-2 aspect-[2.55] sm:col-span-1 sm:row-span-2' => $loop->first, 'aspect-[1.8] min-h-0' => !$loop->first])>
            @endforeach
        </div>
        <div class="grid gap-9 py-8 md:grid-cols-[1.5fr_1fr_1fr_1.15fr]">
            <div>
                <x-site.brand />
                <p class="my-4 max-w-sm text-sm leading-relaxed text-neutral-300">{{ __('site.footer_intro') }}</p>
                <div class="flex flex-col items-start text-sm">
                    @foreach (config('safemax.office.phones') as $number => $label)
                        <a href="tel:{{ $number }}" class="inline-flex min-h-11 items-center gap-3 hover:underline">
                            <svg aria-hidden="true" class="size-5 shrink-0 text-neutral-300" viewBox="0 0 24 24" fill="none">
                                <path d="M7 3H4a1 1 0 0 0-1 1c0 9.4 7.6 17 17 17a1 1 0 0 0 1-1v-3l-5-2-2 2a13 13 0 0 1-7-7l2-2-2-5Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            {{ $label }}
                        </a>
                    @endforeach
                    <a href="mailto:{{ config('safemax.office.email') }}" class="inline-flex min-h-11 items-center gap-3 hover:underline">
                        <svg aria-hidden="true" class="size-5 shrink-0 text-neutral-300" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.5" stroke-linejoin="round">
                            <rect x="2.5" y="5" width="19" height="14" rx="2" />
                            <path d="m3 6 9 7 9-7" />
                        </svg>
                        {{ config('safemax.office.email') }}
                    </a>
                </div>
            </div>
            <address class="text-sm leading-relaxed not-italic text-neutral-300">
                <h2 class="mb-3 text-base font-semibold text-white">{{ __('site.footer_address') }}</h2>
                <x-site.office-address />
                <h2 class="mt-5 mb-3 text-base font-semibold text-white">{{ __('site.warehouse_address') }}</h2>
                {{ config('safemax.warehouse_address') }}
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
