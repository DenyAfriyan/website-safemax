<section aria-labelledby="experience-title" class="site-container grid items-center gap-12 px-0 py-16 lg:grid-cols-[1.4fr_1fr] lg:px-10">
    <div>
        <x-site.section-label class="mb-7 text-brand">{{ __('site.experience_label') }}</x-site.section-label>
        <h2 id="experience-title" class="text-5xl font-normal md:text-6xl">{{ __('site.experience_title') }}</h2>
        <p class="mt-6 max-w-lg leading-relaxed">{{ __('site.experience_intro') }}</p>
        <dl class="mt-8 grid max-w-2xl grid-cols-3 gap-2 text-center text-white">
            @foreach ([__('site.founded') => '2013', __('site.contracts') => '105', __('site.iso') => '3'] as $label => $value)
                <div class="flex flex-col-reverse gap-2 bg-brand px-2 py-5 md:py-6">
                    <dt class="text-sm">{{ $label }}</dt>
                    <dd class="text-2xl font-bold md:text-4xl">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
    <div>
        <p id="experience-scroll-hint" class="mb-4 text-sm text-neutral-600">{{ __('site.scroll_projects') }}</p>
        <div role="region" aria-label="{{ __('site.timeline') }}" aria-describedby="experience-scroll-hint" tabindex="0"
            class="max-h-96 overflow-y-auto pl-8 pr-4 [scrollbar-color:var(--color-brand)_transparent] [scrollbar-width:thin] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand">
            <x-site.project-timeline :projects="config('safemax.experience')" />
        </div>
    </div>
</section>
