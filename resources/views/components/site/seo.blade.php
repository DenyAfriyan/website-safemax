@props(['title', 'description'])
@php
    $office = config('safemax.office');
    $base = rtrim(config('app.url'), '/');
    $canonical = $base.request()->getPathInfo();
    $logo = $base.'/images/safemax/emblem.webp';
    $socialImage = $logo;
    $project = config('safemax.projects.'.request()->route('project'));
    if (request()->routeIs('projects.show') && is_array($project)) {
        $socialImage = $base.'/images/safemax/'.$project['image'].'.jpg';
    }
    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'Organization',
                '@id' => $base.'/#organization',
                'name' => 'PT Safemax Indonesia',
                'url' => $base.'/',
                'logo' => $logo,
                'telephone' => '+62-21-2246-7888',
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => $office['street'],
                    'addressLocality' => $office['city'],
                    'addressRegion' => $office['region'],
                    'postalCode' => $office['postal_code'],
                    'addressCountry' => 'ID',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $base.'/#website',
                'url' => $base.'/',
                'name' => 'Safemax Indonesia',
                'alternateName' => 'PT Safemax Indonesia',
                'inLanguage' => 'en',
                'publisher' => ['@id' => $base.'/#organization'],
            ],
            [
                '@type' => 'WebPage',
                '@id' => $canonical.'#webpage',
                'url' => $canonical,
                'name' => $title,
                'description' => $description,
                'inLanguage' => 'en',
                'isPartOf' => ['@id' => $base.'/#website'],
                'about' => ['@id' => $base.'/#organization'],
            ],
        ],
    ];
    if (request()->routeIs('projects.show') && is_array($project)) {
        $schema['@graph'][] = [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => __('site.projects'), 'item' => $base.'/#proyek'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => __($project['title']), 'item' => $canonical],
            ],
        ];
    }
@endphp
<link rel="canonical" href="{{ $canonical }}">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta property="og:type" content="website">
<meta property="og:site_name" content="Safemax Indonesia">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $socialImage }}">
<meta property="og:image:alt" content="{{ $socialImage === $logo ? 'PT Safemax Indonesia logo' : $title }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $socialImage }}">
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
