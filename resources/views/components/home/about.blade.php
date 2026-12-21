<section id="tentang" aria-labelledby="about-title" class="site-container py-18 lg:py-20">
    <x-site.section-label class="mb-8 text-brand">{{ __('site.about') }}</x-site.section-label>
    <div class="grid gap-9 lg:grid-cols-[1.35fr_1fr] lg:items-center lg:gap-16">
        <div>
            <h2 id="about-title" class="mb-9 text-4xl leading-tight font-bold md:text-6xl">PT SAFEMAX INDONESIA</h2>
            <div class="relative isolate max-w-2xl pr-[15%] pb-[8%] pt-[6%] before:absolute before:inset-[0_6%_16%_18%] before:-z-10 before:bg-brand">
                <img src="{{ asset('images/safemax/'.config('safemax.home_images.about')) }}" alt="{{ __('site.terminal_photo') }}" width="1440" height="1080" loading="lazy" decoding="async"
                    class="aspect-[1.1] w-full object-cover">
                <img src="{{ asset('images/safemax/assembly.webp') }}" alt="{{ __('site.assembly') }}" loading="lazy"
                    class="absolute right-0 bottom-0 aspect-[1.13] w-2/5 border-4 border-white object-cover">
            </div>
        </div>
        <div class="max-w-prose space-y-5 text-base leading-relaxed">
            <p>{{ __('site.home_profile') }}</p>
            <p>{{ __('site.home_approach') }}</p>
        </div>
    </div>
</section>
<section aria-labelledby="vision-title" class="mx-auto mb-16 grid max-w-[90rem] items-start gap-6 lg:grid-cols-[39%_1fr] lg:gap-0">
    <img src="{{ asset('images/safemax/training.webp') }}" alt="{{ __('site.training') }}" loading="lazy" class="aspect-[1.2] w-full object-cover">
    <div>
        <div class="px-4 lg:pr-10 lg:pl-28">
            <x-site.section-label class="mb-5 text-brand">{{ __('site.vision_mission') }}</x-site.section-label>
            <h2 id="vision-title" class="text-3xl font-bold md:text-6xl">{{ __('site.vision_title') }}</h2>
            <p class="mt-4 text-sm leading-relaxed md:text-base">{{ __('site.vision_intro') }}</p>
        </div>
        <div class="mt-8 grid gap-6 bg-brand px-6 py-8 text-white sm:grid-cols-2 lg:-ml-14 lg:px-14 lg:py-12">
            <div><h3 class="mb-3 text-4xl font-light">{{ __('site.vision') }}</h3><p class="text-sm leading-relaxed">{{ __('site.vision_short') }}</p></div>
            <div class="sm:border-l sm:border-white/45 sm:pl-8"><h3 class="mb-3 text-4xl font-light">{{ __('site.mission') }}</h3><p class="text-sm leading-relaxed">{{ __('site.mission_short') }}</p></div>
        </div>
    </div>
</section>
