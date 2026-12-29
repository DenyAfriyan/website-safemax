<section id="proyek" aria-labelledby="projects-title" class="relative isolate pt-16">
    <div class="absolute inset-x-0 top-0 -z-10 h-[75%] bg-brand bg-[radial-gradient(circle_at_center,#ffffff13_1px,transparent_1.5px)] bg-[length:20px_20px]"></div>
    <div class="site-container">
        <x-site.section-label class="mb-6 text-white">{{ __('site.projects') }}</x-site.section-label>
        <h2 id="projects-title" class="text-4xl font-semibold text-white md:text-6xl">{{ __('site.featured') }}</h2>
        <p class="mt-4 mb-6 max-w-3xl leading-relaxed text-white/90">{{ __('site.featured_intro') }}</p>
        <ul class="home-card-track auto-cols-[min(84%,22rem)] lg:auto-cols-[minmax(0,1fr)]" tabindex="0" aria-label="{{ __('site.featured_list') }}">
            @foreach (config('safemax.featured_projects') as $slug)
                @php($project = config("safemax.projects.$slug"))
                <li class="snap-start">
                    <a href="{{ route('projects.show', $slug) }}" class="group block focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand">
                        <div @class(['flex min-h-50 flex-col p-6', 'bg-[#207da1] text-white' => in_array($loop->index, [1, 2], true), 'bg-white' => !in_array($loop->index, [1, 2], true)])>
                            <h3 class="font-bold group-hover:underline">{{ __($project['title']) }}</h3>
                            <p class="mt-2 mb-4 text-sm leading-relaxed">{{ __($project['description']) }}</p>
                            <span aria-hidden="true" class="mt-auto self-start bg-white px-4 py-1 text-2xl text-brand">→</span>
                        </div>
                        <img src="{{ asset('images/safemax/'.($project['featured_image'] ?? $project['image']).'.jpg') }}" alt="" loading="lazy" class="aspect-[1.9] w-full object-cover">
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
