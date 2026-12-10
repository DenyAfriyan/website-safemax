<section id="beranda" data-service-slider aria-labelledby="hero-title" class="relative isolate overflow-hidden bg-ink text-white">
    <h1 id="hero-title" class="sr-only">{{ __('site.hero_title') }}</h1>

    <div id="service-slides" aria-live="polite">
        @foreach (config('safemax.services') as [$id, $title, $description, $image])
            <article data-service-slide="{{ $id }}" @if (! $loop->first) hidden @endif>
                <div class="relative isolate flex min-h-[36rem] items-end pb-44 sm:min-h-[35rem] sm:pb-32 lg:min-h-[min(62vw,46rem)] lg:items-center lg:pb-24">
                    @if ($loop->first || $id === 'procurement')
                        <video muted playsinline preload="{{ $loop->first ? 'metadata' : 'none' }}" aria-hidden="true"
                            poster="{{ asset("images/safemax/{$image}.jpg") }}"
                            class="absolute inset-0 -z-20 size-full object-cover">
                            <source src="{{ asset($id === 'procurement' ? 'videos/material-equipment.mp4' : 'videos/home-hero.mp4') }}" type="video/mp4">
                        </video>
                    @else
                    <img src="{{ asset("images/safemax/{$image}.jpg") }}" alt=""
                        @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                        class="absolute inset-0 -z-20 size-full object-cover">
                    @endif
                    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-linear-to-t from-black/95 via-black/55 to-black/20 lg:bg-linear-to-r lg:from-black/90 lg:via-black/60 lg:to-black/15"></div>
                    <div aria-hidden="true" class="absolute inset-x-0 bottom-0 -z-10 h-48 bg-linear-to-t from-slate-950/90 to-transparent"></div>
                    <div class="site-container py-12 sm:py-16 lg:px-[9%]">
                        <h2 class="max-w-4xl text-4xl leading-[1.05] font-semibold tracking-tight text-balance sm:text-5xl lg:text-7xl">
                            {{ __($title) }}
                        </h2>
                        <p class="mt-5 max-w-xl text-base leading-relaxed text-white/90 sm:text-lg">{{ __($description) }}</p>
                        <x-site.arrow-link :href="route('services.show', $id)" class="mt-7 rounded-sm bg-brand px-5 py-3 text-white hover:bg-blue-800">
                            {{ __('site.view_service') }}
                        </x-site.arrow-link>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <nav aria-label="{{ __('site.select_service') }}" class="absolute inset-x-0 bottom-5 sm:bottom-8 lg:bottom-[10%]">
        <ul class="site-container relative grid grid-cols-2 gap-x-4 before:pointer-events-none before:absolute before:inset-x-0 before:top-0 before:hidden before:h-0.5 before:rounded-full before:bg-white/45 sm:grid-cols-3 lg:w-[84%] lg:grid-cols-6 lg:gap-x-8 lg:before:block">
            @foreach (config('safemax.services') as [$id, $title])
                <li class="min-w-0">
                    <a href="#{{ $id }}" data-service-select="{{ $id }}" aria-controls="service-slides" @if ($loop->first) aria-current="true" @endif
                        class="relative inline-flex min-h-11 items-start pt-2.5 pb-2 text-sm leading-tight font-semibold text-white transition-colors before:pointer-events-none before:absolute before:inset-x-0 before:bottom-0 before:h-0.5 before:origin-left before:scale-x-0 before:rounded-full before:bg-sky-400 before:transition-transform before:duration-300 before:ease-out hover:text-blue-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white aria-[current=true]:before:scale-x-100 motion-reduce:before:transition-none lg:text-base lg:before:-top-px lg:before:bottom-auto lg:before:h-1">
                        {{ $loop->first ? __('site.design_short') : __($title) }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</section>
