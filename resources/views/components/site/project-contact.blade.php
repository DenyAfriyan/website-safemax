@props(['headingId' => 'project-contact-title'])
<section aria-labelledby="{{ $headingId }}" {{ $attributes->class('site-container grid bg-brand text-white md:grid-cols-2') }}>
    <img src="{{ asset('images/safemax/'.config('safemax.project_contact_image')) }}" alt="{{ __('site.project_meeting') }}" loading="lazy"
        class="aspect-[2.5] size-full object-cover">
    <div class="flex flex-col items-start justify-center px-6 py-8 lg:px-12">
        <h2 id="{{ $headingId }}" class="text-2xl font-bold lg:text-3xl">{{ __('site.cta_title') }}</h2>
        <p class="mt-4 max-w-md">{{ __('site.cta_description') }}</p>
        <x-site.arrow-link :href="route('contact')" class="mt-4 -ml-4 text-white hover:underline">{{ __('site.contact_us') }}</x-site.arrow-link>
    </div>
</section>
