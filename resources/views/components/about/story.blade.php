<section aria-labelledby="story-title" class="site-container grid gap-7 pt-12 pb-16 sm:pb-20 lg:grid-cols-[28%_minmax(0,1.25fr)_minmax(0,1fr)] lg:items-start lg:gap-x-8 lg:gap-y-12">
    <h2 id="story-title" class="text-3xl leading-tight font-bold md:text-4xl">{{ __('site.story_title') }}</h2>
    <div class="space-y-5 leading-relaxed text-neutral-700">
        <p>{{ __('site.story_start') }}</p>
        <p>{{ __('site.story_projects') }}</p>
        <p>{{ __('site.story_industry') }}</p>
    </div>
    <x-site.project-timeline :projects="array_slice(config('safemax.experience'), 1, 3)" class="ml-8" />
    <p class="border-l-2 border-brand pl-4 leading-relaxed text-neutral-700 lg:col-span-2 lg:col-start-2">
        {{ __('site.story_safety') }}
    </p>
</section>
