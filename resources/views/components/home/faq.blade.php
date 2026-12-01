<section aria-labelledby="faq-title" class="site-container grid gap-10 py-16 lg:grid-cols-[.9fr_1.1fr] lg:gap-20 lg:px-4 lg:py-22">
    <div>
        <x-site.section-label class="mb-6 text-brand">{{ __('site.why_us') }}</x-site.section-label>
        <h2 id="faq-title" class="max-w-md text-4xl leading-tight font-bold">{{ __('site.expertise') }} <span class="text-brand">{{ __('site.safety') }}</span></h2>
        <p class="mt-4 mb-6 leading-relaxed">{{ __('site.faq_intro') }}</p>
        <div class="relative isolate mr-4 mb-4 before:absolute before:top-1/2 before:-right-4 before:-bottom-4 before:left-2/3 before:-z-10 before:rounded-br-2xl before:bg-brand">
            <img src="{{ asset('images/safemax/safety.webp') }}" alt="{{ __('site.safety_photo') }}" loading="lazy" class="aspect-[1.82] w-full object-cover object-[50%_45%]">
        </div>
    </div>
    <div>
        @foreach (config('safemax.faq') as $question => $answer)
            <details name="safemax-faq" class="group">
                <summary class="flex min-h-20 cursor-pointer list-none items-center justify-between gap-4 py-4 text-lg font-semibold md:text-2xl [&::-webkit-details-marker]:hidden">
                    {{ __($question) }}
                    <span aria-hidden="true" class="mr-2 size-4 shrink-0 rotate-45 border-r-4 border-b-4 border-brand group-open:rotate-225"></span>
                </summary>
                <p class="pb-5 pr-8 leading-relaxed">{{ __($answer) }}</p>
            </details>
        @endforeach
    </div>
</section>
