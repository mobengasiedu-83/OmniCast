<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark']) data-theme="{{ $theme ?? 'ember' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background colour based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(0.985 0.004 265);
            }

            html.dark {
                background-color: oklch(0.18 0.02 274);
            }
        </style>

        <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="any">
        <link rel="icon" href="{{ asset('favicon.png') }}?v=2" type="image/png" sizes="512x512">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}?v=2">

        @fonts

        @php
            /*
             * The root view's SEO block. A controller hands in `seo` (title,
             * description, canonical, type) and `jsonLd` through
             * `withViewData()`; HomeController does so for the landing page,
             * ProductController for each commercial page and BlogController for
             * an article. Failing both, the page keeps the application name and
             * its own URL, which is what the signed-in screens want.
             */
            $seoTitle = $seo['title'] ?? config('app.name', 'OmniCast');
            $seoDescription = $seo['description'] ?? null;
            $canonicalUrl = $seo['canonical'] ?? request()->url();
            $ogType = $seo['type'] ?? 'website';
            $ogDescription = $seo['og_description'] ?? $seoDescription;
        @endphp

        @viteReactRefresh
        @vite(['resources/css/app.css', 'resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"])
        @if ($seoDescription)
            <meta head-key="description" name="description" content="{{ $seoDescription }}">
        @endif
        <link head-key="canonical" rel="canonical" href="{{ $canonicalUrl }}">
        <meta head-key="og:type" property="og:type" content="{{ $ogType }}">
        <meta head-key="og:title" property="og:title" content="{{ $seoTitle }}">
        @if ($ogDescription)
            <meta head-key="og:description" property="og:description" content="{{ $ogDescription }}">
        @endif
        <meta head-key="og:url" property="og:url" content="{{ $canonicalUrl }}">
        <x-inertia::head>
            <title>{{ $seoTitle }}</title>
        </x-inertia::head>
        <x-json-ld :data="$jsonLd ?? []" />

        {{-- Vendor tracking tags pasted under Admin -> Integrations. --}}
        @foreach ($integrationHeadScripts ?? [] as $integrationHeadScript)
            {!! $integrationHeadScript !!}
        @endforeach
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />

        {{-- Body tags (for example the Google Tag Manager noscript frame). --}}
        @foreach ($integrationBodyScripts ?? [] as $integrationBodyScript)
            {!! $integrationBodyScript !!}
        @endforeach
    </body>
</html>
