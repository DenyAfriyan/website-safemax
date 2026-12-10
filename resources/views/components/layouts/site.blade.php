@props([
    'title' => 'PT Safemax Indonesia | Fire Protection & Engineering',
    'description' => __('site.site_meta'),
])

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $description }}">
    <title>{{ $title }}</title>
    <x-site.seo :title="$title" :description="$description" />
    <link rel="icon" type="image/webp" href="{{ asset('images/safemax/emblem.webp') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-ink">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:z-50 focus:bg-white focus:p-4">{{ __('site.skip') }}</a>
    <x-site.header />
    <main id="main-content">
        {{ $slot }}
    </main>
    <x-site.footer />
</body>
</html>
