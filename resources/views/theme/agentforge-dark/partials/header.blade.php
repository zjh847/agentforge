@php
    $currentPath = request()->path();
    $isHome = $currentPath === '' || $currentPath === '/';
    $agentForgeRepositoryUrl = 'https://github.com/zjh847/agentforge';
@endphp

<header class="af-header" data-af-header>
    <div class="af-shell af-header__row">
        <a href="{{ route('site.home') }}" class="af-brand" aria-label="{{ $siteName }}">
            @if(!empty($siteLogo))
                <img src="{{ $siteLogo }}" alt="{{ $siteName }}" class="af-brand__logo">
            @else
                <span class="af-brand__mark" aria-hidden="true">
                    <i data-lucide="zap"></i>
                </span>
                <span class="af-brand__name">{{ $siteName }}</span>
            @endif
        </a>

        <nav class="af-nav" aria-label="主导航">
            <a href="{{ route('site.home') }}" class="{{ $isHome ? 'is-active' : '' }}">{{ __('front.nav.home') }}</a>
            @foreach($navCategories as $categoryItem)
                <a href="{{ route('site.category', $categoryItem->slug) }}" class="{{ request()->is('category/'.$categoryItem->slug) ? 'is-active' : '' }}">{{ $categoryItem->name }}</a>
            @endforeach
            <a href="{{ route('site.archive') }}" class="{{ request()->routeIs('site.archive*') ? 'is-active' : '' }}">{{ __('site.archive_title') }}</a>
            <a href="{{ route('site.about') }}" class="{{ request()->routeIs('site.about') ? 'is-active' : '' }}">关于</a>
        </nav>

        <div class="af-header__actions">
            <button
                type="button"
                class="af-icon-button"
                data-af-search-open
                aria-label="打开搜索"
                aria-expanded="false"
                aria-controls="af-search-panel"
            >
                <i data-lucide="search" aria-hidden="true"></i>
            </button>
            <a href="{{ $agentForgeRepositoryUrl }}" class="af-header__repo" target="_blank" rel="noopener noreferrer">
                <i data-lucide="github" aria-hidden="true"></i>
                <span>开源仓库</span>
            </a>
            <button
                type="button"
                class="af-icon-button af-menu-trigger"
                data-af-menu-trigger
                aria-expanded="false"
                aria-controls="af-mobile-nav"
                aria-label="打开导航"
            >
                <i data-lucide="menu" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <div id="af-search-panel" class="af-search-panel" data-af-search-panel hidden>
        <div class="af-shell af-search-panel__inner">
            <form method="get" action="{{ route('site.home') }}" class="af-search-form" role="search">
                <i data-lucide="search" aria-hidden="true"></i>
                <label class="af-sr-only" for="af-site-search">{{ __('site.search_placeholder') }}</label>
                <input id="af-site-search" type="search" name="search" value="{{ request('search') }}" placeholder="{{ __('site.search_placeholder') }}" data-af-search-input>
                <button type="submit">{{ __('site.search_button') }}</button>
            </form>
            <button type="button" class="af-icon-button" data-af-search-close aria-label="关闭搜索">
                <i data-lucide="x" aria-hidden="true"></i>
            </button>
        </div>
    </div>

    <nav id="af-mobile-nav" class="af-mobile-nav" data-af-mobile-nav aria-label="移动导航" hidden>
        <div class="af-shell af-mobile-nav__inner">
            <a href="{{ route('site.home') }}" class="{{ $isHome ? 'is-active' : '' }}">{{ __('front.nav.home') }}</a>
            @foreach($navCategories as $categoryItem)
                <a href="{{ route('site.category', $categoryItem->slug) }}" class="{{ request()->is('category/'.$categoryItem->slug) ? 'is-active' : '' }}">{{ $categoryItem->name }}</a>
            @endforeach
            <a href="{{ route('site.archive') }}">{{ __('site.archive_title') }}</a>
            <a href="{{ route('site.about') }}" class="{{ request()->routeIs('site.about') ? 'is-active' : '' }}">关于 AgentForge</a>
            <a href="{{ $agentForgeRepositoryUrl }}" target="_blank" rel="noopener noreferrer">GitHub 开源仓库</a>
        </div>
    </nav>
</header>
