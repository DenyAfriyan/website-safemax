@php
    [$titlePrefix, $titleRest] = array_pad(explode(' ', __($project['title']), 2), 2, '');
@endphp

<x-layouts.site :title="__($project['title']).' | PT Safemax Indonesia'" :description="__($project['description'])">
    <div class="site-container">
        <nav aria-label="{{ __('site.breadcrumbs') }}" class="py-6 text-sm">
            <ol class="flex flex-wrap items-center gap-3">
                <li><a href="{{ route('home') }}#proyek" class="hover:text-brand hover:underline">{{ __('site.projects') }}</a></li>
                <li aria-hidden="true" class="text-neutral-500">›</li>
                <li aria-current="page">{{ __($project['title']) }}</li>
            </ol>
        </nav>

        <div class="grid items-end gap-6 pt-7 pb-8 lg:grid-cols-[minmax(0,1fr)_minmax(15rem,24%)] lg:gap-10 lg:pt-12 lg:pb-10">
            <div>
                <p class="mb-4 inline-block bg-brand px-4 py-1.5 text-sm text-white">{{ __($project['category']) }}</p>
                <h1 class="text-4xl leading-tight font-bold tracking-tight sm:text-6xl lg:text-[clamp(3.5rem,6vw,6rem)]">{{ $titlePrefix }} <span class="text-brand">{{ $titleRest }}</span></h1>
                <p class="mt-4 max-w-3xl text-lg text-neutral-600">{{ __($project['description']) }}</p>
            </div>
            <dl class="grid grid-cols-2 gap-4 border-t border-neutral-200 pt-4 lg:grid-cols-1 lg:gap-0 lg:divide-y lg:divide-neutral-200 lg:border-t-0 lg:border-l lg:pt-0 lg:pl-6">
                @foreach ([__('site.period') => $project['date'], __('site.location') => $project['location']] as $label => $value)
                    <div class="lg:py-3 lg:first:pt-0 lg:last:pb-0">
                        <dt class="text-sm text-neutral-600">{{ $label }}</dt>
                        <dd class="mt-1 font-semibold text-ink sm:text-lg">{{ __($value) }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <x-projects.gallery :title="__($project['title'])" :images="[$project['image'], ...$project['gallery']]" />

        <section aria-labelledby="project-description" class="py-12 lg:py-16">
            <h2 id="project-description" class="mb-5 text-xl font-semibold">{{ __('site.project_description') }}</h2>
            <p class="max-w-5xl text-lg leading-relaxed">{{ __($project['body']) }}</p>
        </section>

        <section aria-labelledby="other-projects" class="pb-14 lg:pb-20">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h2 id="other-projects" class="text-xl font-semibold">{{ __('site.other_projects') }}</h2>
                <a href="{{ route('home') }}#proyek" class="text-sm font-semibold text-brand hover:underline">{{ __('site.all_projects') }}</a>
            </div>
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($relatedProjects as $slug => $related)
                    <li>
                        <a href="{{ route('projects.show', $slug) }}" class="group block">
                            <img src="{{ asset('images/safemax/'.$related['image'].'.jpg') }}" alt="" loading="lazy" class="aspect-[1.35] w-full object-cover">
                            <h3 class="mt-3 font-bold group-hover:text-brand group-hover:underline">{{ __($related['title']) }}</h3>
                            <p class="mt-2 text-sm text-neutral-600">{{ __($related['description']) }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <x-site.project-contact class="mb-12 lg:mb-20" />
</x-layouts.site>
