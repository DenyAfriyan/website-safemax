<section id="layanan" aria-labelledby="services-title" class="relative isolate overflow-hidden pt-16 pb-12">
    <div class="absolute inset-x-0 top-0 -z-10 h-[28rem] bg-ink">
        <img src="{{ asset('images/safemax/assembly.webp') }}" alt="" loading="lazy" class="size-full object-cover opacity-30">
    </div>
    <div class="site-container">
        <x-site.section-label class="mb-6 text-white">{{ __('site.services') }}</x-site.section-label>
        <h2 id="services-title" class="max-w-xl text-4xl leading-tight font-semibold text-white md:text-6xl">{{ __('site.services_title') }}</h2>
        <p class="mt-3 mb-6 max-w-4xl leading-relaxed text-white/90">{{ __('site.services_intro') }}</p>
        <ul class="home-card-track auto-cols-[min(85%,26rem)] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden" tabindex="0" aria-label="{{ __('site.service_list') }}">
            @foreach (config('safemax.services') as [$id, $title, $description, $image])
                <li id="{{ $id }}" class="flex min-h-120 snap-start flex-col bg-neutral-100 p-5 text-ink transition-colors duration-300 ease-out hover:bg-ink hover:text-white focus-within:bg-ink focus-within:text-white target:ring-4 target:ring-inset target:ring-brand motion-reduce:transition-none">
                    <img src="{{ asset("images/safemax/{$image}.webp") }}" alt="" loading="lazy" class="aspect-[1.8] w-full object-cover">
                    <h3 class="mt-6 text-lg font-bold">{{ __($title) }}</h3>
                    <p class="mt-4 mb-6 text-sm leading-relaxed">{{ __($description) }}</p>
                    <x-site.arrow-link :href="route('services.show', $id)" :label="__('site.view_details', ['title' => __($title)])" class="mt-auto self-start bg-white text-brand hover:bg-blue-100" />
                </li>
            @endforeach
        </ul>
    </div>
</section>
