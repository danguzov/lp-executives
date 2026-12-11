<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $routeName = Route::currentRouteName();
        if ($routeName === 'contact.store') {
            $routeName = 'contact';
        }
        $page = array_merge(
            config('seo.pages.'.$routeName) ?? [],
            (isset($seo) && is_array($seo)) ? $seo : [],
        );
        $seoTitle = $page['title'] ?? 'LP-Executives';
        $seoDescription = $page['description'] ?? null;
        $seoType = $page['type'] ?? 'website';
        $path = $page['path'] ?? '/';
        $base = rtrim(url('/'), '/');
        $seoUrl = $path === '/' ? $base.'/' : $base.'/'.trim($path, '/').'/';
        $seoImage = url($page['image'] ?? config('seo.image'));
        $seoLogo = url(config('seo.logo'));
        $siteName = config('seo.site_name');
        $orgId = $base.'/#organization';
        $siteId = $base.'/#website';
        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $orgId,
                    'name' => $siteName,
                    'url' => $base,
                    'logo' => [
                        '@type' => 'ImageObject',
                        '@id' => $seoLogo,
                        'url' => $seoLogo,
                        'contentUrl' => $seoLogo,
                        'caption' => $siteName,
                        'inLanguage' => 'en-US',
                    ],
                    'description' => config('seo.organization'),
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $siteId,
                    'url' => $base.'/',
                    'name' => $siteName,
                    'publisher' => ['@id' => $orgId],
                    'inLanguage' => 'en-US',
                ],
                [
                    '@type' => 'ImageObject',
                    '@id' => $seoImage,
                    'url' => $seoImage,
                    'width' => '200',
                    'height' => '200',
                    'inLanguage' => 'en-US',
                ],
                array_filter([
                    '@type' => 'WebPage',
                    '@id' => $seoUrl.'#webpage',
                    'url' => $seoUrl,
                    'name' => $seoTitle,
                    'description' => $seoDescription,
                    'isPartOf' => ['@id' => $siteId],
                    'about' => ['@id' => $orgId],
                    'primaryImageOfPage' => ['@id' => $seoImage],
                    'inLanguage' => 'en-US',
                ]),
            ],
        ];
    @endphp
    <title>{{ $seoTitle }}</title>
    @if ($seoDescription)
        <meta name="description" content="{{ $seoDescription }}">
    @endif
    <link rel="canonical" href="{{ $seoUrl }}">
    <meta name="robots" content="follow, index, max-snippet:-1, max-video-preview:-1, max-image-preview:large">
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="{{ $seoType }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    @if ($seoDescription)
        <meta property="og:description" content="{{ $seoDescription }}">
    @endif
    <meta property="og:url" content="{{ $seoUrl }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    @if ($seoDescription)
        <meta name="twitter:description" content="{{ $seoDescription }}">
    @endif
    <meta name="twitter:image" content="{{ $seoImage }}">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/media/2024/12/cropped-lp-favicon-512-180x180-1-150x150.png" sizes="32x32">
    <link rel="icon" href="/media/2024/12/cropped-lp-favicon-512-180x180-1.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/media/2024/12/cropped-lp-favicon-512-180x180-1.png">
    <meta name="msapplication-TileImage" content="{{ url('/media/2024/12/cropped-lp-favicon-512-180x180-1.png') }}">
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="site">
        @yield('content')
    </body>
</html>
