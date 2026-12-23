<!DOCTYPE html>
<html lang="en">
<head>
    @php
        $pagePath = '/' . trim(request()->path(), '/');
        $pagePath = $pagePath === '/' ? '/' : $pagePath;
        $seoPages = [
            '/' => [
                'title' => 'Quick Tire & Key | Used Tires & Flat Repair in Southwest Philadelphia',
                'description' => 'Used tires inspected, mounted & balanced from $55. Flat repair from $25. Call or text Quick Tire & Key on Woodland Ave, Southwest Philadelphia: your size, your total price and your time in under 60 seconds.',
                'ogTitle' => 'Quick Tire & Key | Your size. Your price. Your time.',
                'ogDescription' => 'Used tires & flat repair in Southwest Philly. Total price, mounted & balanced, confirmed in under 60 seconds.',
            ],
            '/keys' => [
                'title' => 'Car Keys While You Wait | Quick Tire & Key, Southwest Philadelphia',
                'description' => 'Key fob battery, new shell, transponder and smart key copies done at the counter while your tire is mounted. Shop customer offer: $20 off a key copy.',
                'ogTitle' => 'Car keys while you wait | Quick Tire & Key',
                'ogDescription' => 'Key fob batteries, new shells and key copies, done at the counter while we work on your tire.',
            ],
        ];
        $isNotFound = !array_key_exists($pagePath, $seoPages);
        $pageSeo = $seoPages[$pagePath] ?? $seoPages['/'];
        if ($isNotFound) {
            $pageSeo = [
                'title' => 'This Page Took a Detour | Quick Tire & Key',
                'description' => 'The page you requested could not be found. Contact Quick Tire & Key in Southwest Philadelphia.',
                'ogTitle' => 'This Page Took a Detour | Quick Tire & Key',
                'ogDescription' => 'The page you requested could not be found.',
            ];
        }
        $canonicalUrl = rtrim(config('app.url'), '/') . ($pagePath === '/' ? '/' : $pagePath);
        $businessSchema = [
            '@context' => 'https://schema.org',
            '@type' => ['TireShop', 'AutoRepair'],
            'name' => 'Quick Tire & Key',
            'url' => rtrim(config('app.url'), '/'),
            'image' => rtrim(config('app.url'), '/') . '/assets/img/og-share.jpg',
            'telephone' => '+1-215-989-0101',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '5803 Woodland Ave',
                'addressLocality' => 'Philadelphia',
                'addressRegion' => 'PA',
                'postalCode' => '19143',
                'addressCountry' => 'US',
            ],
            'openingHoursSpecification' => [[
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '08:00',
                'closes' => '17:00',
            ]],
        ];
    @endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#2436C9">
    <meta name="site-url" content="{{ rtrim(config('app.url'), '/') }}">
    <meta name="description" content="{{ $pageSeo['description'] }}">
    @if ($isNotFound)
        <meta name="robots" content="noindex, nofollow">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_US">
    <meta property="og:title" content="{{ $pageSeo['ogTitle'] }}">
    <meta property="og:description" content="{{ $pageSeo['ogDescription'] }}">
    @unless ($isNotFound)
        <meta property="og:url" content="{{ $canonicalUrl }}">
        <link rel="canonical" href="{{ $canonicalUrl }}">
    @endunless
    <meta property="og:image" content="{{ rtrim(config('app.url'), '/') . '/assets/img/og-share.jpg' }}">
    <meta property="og:image:alt" content="Quick Tire &amp; Key, 5803 Woodland Ave, Philadelphia, PA 19143">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('assets/img/favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,100..900&display=swap" rel="stylesheet">
    <title>{{ $pageSeo['title'] }}</title>

    <script type="application/ld+json">
        @json($businessSchema)
    </script>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div id="app"></div>
</body>
</html>
