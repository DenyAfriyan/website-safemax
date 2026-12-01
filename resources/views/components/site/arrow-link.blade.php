@props(['href', 'label' => null])

<a href="{{ $href }}" @if ($label) aria-label="{{ $label }}" @endif
    {{ $attributes->class('inline-flex min-h-11 items-center justify-center gap-6 px-4 py-2 text-sm font-semibold transition-colors') }}>
    {{ $slot }}
    <span aria-hidden="true" class="text-xl leading-none">→</span>
</a>
