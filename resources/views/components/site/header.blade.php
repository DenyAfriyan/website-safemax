<header class="relative z-30">
    <nav class="site-container flex min-h-20 flex-wrap items-center gap-x-3 py-4 lg:gap-x-10" aria-label="{{ __('site.nav') }}">
        <a href="{{ route('home') }}" aria-label="{{ __('site.home_link') }}" class="header-brand">
            <x-site.brand />
        </a>
        <button type="button" data-collapse-toggle="site-navigation" aria-controls="site-navigation" aria-expanded="false"
            aria-label="{{ __('site.nav_toggle') }}"
            class="ml-auto inline-flex size-11 max-lg:order-1 shrink-0 items-center justify-center rounded text-[#c91d25] hover:bg-red-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current lg:hidden">
            <svg aria-hidden="true" class="size-6" viewBox="0 0 24 24" fill="none">
                <path d="M5 7h14M5 12h14M5 17h14" stroke="currentColor" stroke-linecap="round" stroke-width="2" />
            </svg>
        </button>
        <div id="site-navigation" class="order-last hidden w-full lg:order-none lg:block lg:w-auto">
            <ul class="flex flex-col gap-x-10 gap-y-1 text-sm font-semibold lg:flex-row">
                @foreach ([
                    [__('site.home'), route('home'), 'home'],
                    [__('site.about'), route('about'), 'about'],
                    [__('site.services'), route('services.index'), 'services.*'],
                    [__('site.projects'), route('projects.show'), 'projects.show'],
                    [__('site.contact'), route('contact'), 'contact'],
                ] as [$label, $url, $routeName])
                    @if ($routeName === 'services.*')
                        <x-site.dropdown :label="$label" id="services-menu-panel" :url="$url" :active="request()->routeIs($routeName)"
                            :description="__('site.services_menu')"
                            :links="collect(config('safemax.services'))->map(fn (array $item) => [__($item[1]), route('services.show', $item[0])])" />
                    @elseif ($routeName === 'projects.show')
                        <x-site.dropdown :label="$label" id="projects-menu-panel" :url="$url" :active="request()->routeIs($routeName)"
                            :description="__('site.projects_menu')"
                            :links="collect(config('safemax.projects'))->map(fn (array $item, string $slug) => [__($item['title']), route('projects.show', $slug)])" />
                    @else
                        <li>
                            <a href="{{ $url }}" @if ($routeName && request()->routeIs($routeName)) aria-current="page" @endif
                                class="block py-2 hover:text-brand aria-[current=page]:text-brand">{{ $label }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
        <x-site.language-menu />
    </nav>
</header>
