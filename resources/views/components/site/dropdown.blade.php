@props(['label', 'id', 'description', 'url', 'active' => false, 'links'])

<li data-site-dropdown class="relative">
    <div class="flex items-center gap-1">
        <a href="{{ $url }}" @class(['block py-2 hover:text-brand', 'text-brand' => $active])>{{ $label }}</a>
        <button type="button" data-site-dropdown-toggle aria-controls="{{ $id }}" aria-expanded="false"
            aria-label="{{ __('site.open_options', ['section' => strtolower($label)]) }}" class="group inline-flex size-9 items-center justify-center rounded hover:bg-neutral-100">
            <svg aria-hidden="true" viewBox="0 0 16 16" class="size-4 transition-transform group-aria-expanded:rotate-180 motion-reduce:transition-none" fill="none">
                <path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>
    </div>

    <div id="{{ $id }}" data-site-dropdown-panel hidden class="lg:absolute lg:top-full lg:left-0 lg:w-[33.375rem] lg:pt-1">
        <div class="grid gap-5 border border-neutral-200 bg-white p-5 text-sm font-normal text-ink lg:grid-cols-2 lg:gap-8 lg:px-8 lg:py-6 lg:shadow-lg">
            <div class="border-b border-neutral-200 pb-4 lg:border-r lg:border-b-0 lg:pr-6 lg:pb-0">
                <p class="mb-2 text-xl">{{ $label }}</p>
                <p class="leading-snug">{{ $description }}</p>
                <x-site.arrow-link :href="$url" class="!min-h-8 !gap-2 !px-0 !py-0 text-brand hover:underline">{{ $label }}</x-site.arrow-link>
            </div>
            <ul class="space-y-1">
                @foreach ($links as [$title, $href])
                    <li>
                        <a href="{{ $href }}" @if (url()->current() === $href) aria-current="page" @endif
                            class="block py-2 leading-snug hover:text-brand aria-[current=page]:font-semibold aria-[current=page]:text-brand">{{ $title }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</li>
