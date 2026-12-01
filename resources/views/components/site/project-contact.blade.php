<section aria-labelledby="project-contact-title" class="site-container mb-12 grid bg-brand text-white md:grid-cols-2 lg:mb-20">
    <img src="{{ asset('images/safemax/assembly.webp') }}" alt="{{ __('site.site_team') }}" loading="lazy"
        class="aspect-[2.5] size-full object-cover">
    <div class="flex flex-col items-start justify-center px-6 py-8 lg:px-12">
        <h2 id="project-contact-title" class="text-2xl font-bold lg:text-3xl">{{ __('site.cta_title') }}</h2>
        <p class="mt-4 max-w-md">{{ __('site.cta_description') }}</p>
        <x-site.arrow-link :href="route('contact')" class="mt-4 -ml-4 text-white hover:underline">{{ __('site.contact_us') }}</x-site.arrow-link>
    </div>
</section>
