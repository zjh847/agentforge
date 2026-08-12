<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('site.partials.seo-head')
    @stack('head')
    <link rel="stylesheet" href="{{ asset('themes/agentforge-dark/theme.css') }}">
    <script src="{{ asset('js/lucide.min.js') }}" defer></script>
    @if(!empty($headAnalyticsCode))
        {!! $headAnalyticsCode !!}
    @endif
    @php
        $schemaAtContext = chr(64).'context';
        $schemaAtType = chr(64).'type';
        $websiteSchema = [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'WebSite',
            'name' => $siteName,
            'url' => route('site.home'),
            'potentialAction' => [
                $schemaAtType => 'SearchAction',
                'target' => route('site.home').'?search={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <x-json-ld :data="$websiteSchema" />
</head>
<body class="af-body @yield('bodyClass')">
    <a class="af-skip-link" href="#af-main">跳到主要内容</a>
    @include('theme.agentforge-dark.partials.header')
    <main id="af-main" class="af-main">
        @yield('content')
    </main>
    @include('theme.agentforge-dark.partials.footer')
    @stack('scripts')
    <script src="{{ asset('themes/agentforge-dark/theme.js') }}" defer></script>
</body>
</html>
