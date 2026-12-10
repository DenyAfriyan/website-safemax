@php
    [$slug, $title, $description, $image] = $service;
    $title = __($title);
    $description = __($description);
    $highlight = __($detail['highlight']);
    [$before, $after] = array_pad(explode($highlight, $title, 2), 2, null);
@endphp

<x-layouts.site :title="$title.' | PT Safemax Indonesia'" :description="$description">
    <img src="{{ asset('images/safemax/'.$image.'.jpg') }}" alt="{{ $title }} — PT Safemax Indonesia" fetchpriority="high"
        class="aspect-[1.65] max-h-[36rem] w-full object-cover sm:aspect-[2.6]">

    <div class="mx-auto grid max-w-[90rem] gap-8 px-4 pt-4 pb-14 lg:grid-cols-[minmax(12rem,18%)_minmax(0,1fr)] lg:gap-10 lg:pr-12 lg:pb-16">
        <x-services.navigation :services="$services" :active="$slug" />

        <article class="min-w-0">
            <h1 class="max-w-5xl text-4xl leading-tight tracking-tight md:text-5xl lg:text-6xl">
                {{ $before }}@if ($after !== null)<span class="text-brand">{{ $highlight }}</span>{{ $after }}@endif
            </h1>
            <div class="mt-8 space-y-5 leading-relaxed lg:mt-10 lg:space-y-10">
                <p>{{ $description }}</p>
                <p>{{ __($detail['intro']) }}</p>
            </div>

            <section aria-labelledby="service-scope" class="mt-12 grid items-start gap-7 md:grid-cols-[1.25fr_1fr] lg:mt-14 lg:max-w-[58rem]">
                <div>
                    <h2 id="service-scope" class="mb-6 text-3xl font-bold lg:text-4xl">{{ __('site.scope_first') }} <span class="text-brand">{{ __('site.scope_second') }}</span></h2>
                    <ul class="space-y-6">
                        @foreach ($detail['scope'] as $item)
                            <li class="flex items-start gap-4 font-semibold">
                                <span aria-hidden="true" class="text-lg leading-none text-brand">✓</span>
                                {{ __($item) }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="relative isolate pt-4 pl-4 before:absolute before:top-0 before:left-0 before:-z-10 before:h-2/5 before:w-2/5 before:bg-brand">
                    <img src="{{ asset('images/safemax/'.$image.'.jpg') }}" alt="" loading="lazy" class="aspect-[1.3] w-full object-cover">
                </div>
            </section>

            <div class="mt-10 grid grid-cols-3 gap-3 lg:mt-12 lg:max-w-[58rem]">
                @foreach ($detail['gallery'] as $photo)
                    <img src="{{ asset('images/safemax/'.$photo.'.jpg') }}" alt="" loading="lazy" class="aspect-square w-full object-cover md:aspect-[1.25]">
                @endforeach
            </div>
            <p class="mt-7 leading-relaxed">{{ __($detail['example']) }}</p>
        </article>
    </div>

    <section aria-labelledby="service-contact" class="site-container mb-6 grid bg-brand text-white md:grid-cols-2">
        <img src="{{ asset('images/safemax/assembly.webp') }}" alt="{{ __('site.site_team') }}" loading="lazy"
            class="aspect-[2.5] size-full object-cover">
        <div class="flex flex-col items-start justify-center px-6 py-8 lg:px-12">
            <h2 id="service-contact" class="text-2xl font-bold lg:text-3xl">{{ __('site.cta_title') }}</h2>
            <p class="mt-4 max-w-md">{{ __('site.cta_description') }}</p>
            <x-site.arrow-link :href="route('contact')" class="mt-4 -ml-4 text-white hover:underline">{{ __('site.contact_us') }}</x-site.arrow-link>
        </div>
    </section>
</x-layouts.site>
