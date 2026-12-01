<section aria-labelledby="clients-title" class="site-container py-10 text-center">
    <x-site.section-label class="mb-10 justify-center text-brand">{{ __('site.clients') }}</x-site.section-label>
    <h2 id="clients-title" class="mb-12 text-4xl md:mb-20 md:text-6xl">{{ __('site.clients_title') }}</h2>
    <div class="client-marquee">
        <label class="mb-6 inline-flex min-h-11 cursor-pointer items-center gap-2 text-sm text-neutral-600 motion-reduce:hidden">
            <input type="checkbox" class="size-4 accent-brand">
            {{ __('site.pause_logos') }}
        </label>
        <div class="space-y-6 md:space-y-8">
        @foreach (config('safemax.clients') as $row)
            <div class="client-marquee-window">
                <div class="client-marquee-track">
                    @foreach ([false, true] as $duplicate)
                        <ul class="client-marquee-list" @if ($duplicate) aria-hidden="true" @endif>
                            @foreach ($row as $slug => $label)
                                <li class="flex min-h-20 w-32 shrink-0 items-center justify-center border border-t-4 border-neutral-200 border-t-neutral-300 px-3 py-2 md:min-h-24 md:w-48">
                                    <img src="{{ asset("images/safemax/client-{$slug}.webp") }}" alt="{{ $duplicate ? '' : $label }}" loading="lazy" class="h-15 w-full object-contain">
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        @endforeach
        </div>
    </div>
</section>
