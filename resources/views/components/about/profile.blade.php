<section aria-labelledby="profile-title" class="site-container pt-14 pb-9 sm:pt-20 lg:pt-36">
    <div class="grid gap-6 lg:grid-cols-[30%_minmax(0,1fr)]">
        <h2 id="profile-title" class="max-w-xs text-3xl leading-tight font-bold md:text-4xl">{{ __('site.profile_title') }}</h2>
        <div class="space-y-5 leading-relaxed text-neutral-700">
            <p class="font-semibold text-ink">{{ __('site.profile_intro') }}</p>
            <p>{{ __('site.profile_approach') }}</p>
            <p>{{ __('site.profile_reports') }}</p>
            <dl class="mt-8 grid gap-5 sm:grid-cols-2 sm:gap-8">
                <div>
                    <dt class="mb-2 text-lg font-bold text-ink">{{ __('site.vision') }}</dt>
                    <dd>{{ __('site.vision_full') }}</dd>
                </div>
                <div>
                    <dt class="mb-2 text-lg font-bold text-ink">{{ __('site.mission') }}</dt>
                    <dd>{{ __('site.mission_full') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <dl class="mt-12 grid grid-cols-2 gap-x-4 gap-y-7 text-center sm:mt-16 sm:flex sm:justify-between lg:mt-24">
        @foreach ([__('site.founded') => '2013', __('site.contracts') => '105', __('site.iso') => '3', __('site.service_areas') => count(config('safemax.services'))] as $label => $value)
            <div class="flex flex-col-reverse items-center gap-2">
                <dt class="text-sm text-neutral-600">{{ $label }}</dt>
                <dd class="border-b-2 border-brand pb-1 text-2xl font-bold md:text-4xl">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>
</section>
