@props(['title', 'images'])

<div data-project-gallery>
    <div class="project-gallery">
        @foreach ($images as $image)
            <a href="{{ asset('images/safemax/'.$image.'.webp') }}" data-gallery-image
                aria-label="{{ __('site.enlarge', ['number' => $loop->iteration, 'total' => $loop->count]) }}"
                @class([
                    'group block min-h-0 cursor-zoom-in overflow-hidden focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-white',
                    'col-span-2 lg:col-span-1 lg:row-span-2' => $loop->first,
                ])>
                <img src="{{ asset('images/safemax/'.$image.'.webp') }}" alt="{{ __('site.photo_alt', ['title' => $title, 'number' => $loop->iteration]) }}"
                    @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                    class="aspect-video w-full object-cover motion-safe:transition-transform motion-safe:duration-300 motion-safe:group-hover:scale-[1.025] lg:aspect-auto lg:size-full">
            </a>
        @endforeach
    </div>

    <dialog data-gallery-dialog aria-label="{{ __('site.photo_preview', ['title' => $title]) }}"
        class="m-auto max-h-[calc(100dvh-2rem)] w-[calc(100%-2rem)] max-w-6xl bg-ink p-3 text-white backdrop:bg-black/80 sm:p-5">
        <div class="mb-2 flex items-center justify-between gap-3">
            <p data-gallery-count data-format="{{ __('site.photo_count') }}" aria-live="polite" class="text-sm text-neutral-300"></p>
            <form method="dialog">
                <button type="submit" autofocus class="min-h-11 cursor-pointer px-3 text-sm hover:bg-white/15">{{ __('site.close') }} <span aria-hidden="true">×</span></button>
            </form>
        </div>
        <img data-gallery-preview alt="" class="max-h-[calc(100dvh-12rem)] w-full object-contain">
        <div class="mt-2 flex justify-between gap-3">
            <button type="button" data-gallery-step="-1" class="min-h-11 cursor-pointer px-3 text-sm hover:bg-white/15">‹ {{ __('site.previous') }}</button>
            <button type="button" data-gallery-step="1" class="min-h-11 cursor-pointer px-3 text-sm hover:bg-white/15">{{ __('site.next') }} ›</button>
        </div>
    </dialog>
</div>
