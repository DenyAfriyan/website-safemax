<x-layouts.site :title="__('site.about').' | PT Safemax Indonesia'"
    :description="__('site.about_meta')">
    <div class="site-container py-14 text-center sm:py-20 lg:pt-16 lg:pb-24">
        <h1 class="mx-auto max-w-5xl text-4xl leading-[1.2] font-bold text-balance sm:text-5xl lg:text-6xl">
            {{ __('site.about_headline') }}
            <span class="block">{{ __('site.about_headline_end') }} <span class="text-brand">{{ __('site.about_safety') }}</span></span>
        </h1>
    </div>

    <x-about.banner :image="config('safemax.home_images.team')" :alt="__('site.team_photo')" :width="1280" :height="536" eager />
    <x-about.profile />
    <x-about.banner image="about-industrial-site.png" :alt="__('site.industrial_photo')" :width="5591" :height="1608" offset-right />
    <x-about.story />
</x-layouts.site>
