@props(['image', 'alt', 'width', 'height', 'eager' => false, 'offsetRight' => false])

<div class="mx-auto max-w-[90rem]">
    <div @class([
        'relative isolate before:absolute before:-z-10 before:bg-brand',
        'pt-2 pr-3 pl-2 before:inset-[0_4.5%_6.5%_0] sm:pt-4 sm:pr-5 sm:pl-4' => ! $offsetRight,
        'pr-2 pb-2 pl-3 before:inset-[4.5%_0_0_4%] sm:pr-5 sm:pb-4 sm:pl-5' => $offsetRight,
    ])>
        <img src="{{ asset('images/safemax/'.$image) }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}"
            @if ($eager) fetchpriority="high" @else loading="lazy" decoding="async" @endif
            class="aspect-[1.8] w-full object-cover sm:aspect-auto sm:h-auto">
    </div>
</div>
