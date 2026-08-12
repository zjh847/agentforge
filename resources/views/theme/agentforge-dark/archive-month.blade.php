@extends('theme.agentforge-dark.layout')

@push('head')
    @php
        $schemaAtContext = chr(64).'context';
        $schemaAtType = chr(64).'type';
        $schemaItems = [];
        foreach ((is_object($articles ?? null) && method_exists($articles, 'getCollection') ? $articles->getCollection() : collect($articles ?? []))->take(10) as $schemaArticle) {
            $schemaItems[] = [
                $schemaAtType => 'ListItem',
                'position' => count($schemaItems) + 1,
                'url' => route('site.article', $schemaArticle->slug),
                'name' => $schemaArticle->title,
            ];
        }
        $archiveMonthSchema = [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'CollectionPage',
            'name' => $pageTitle,
            'description' => $pageDescription,
            'url' => $canonicalUrl ?? route('site.archive.month', ['year' => $year, 'month' => $month]),
            'mainEntity' => [
                $schemaAtType => 'ItemList',
                'itemListElement' => $schemaItems,
            ],
        ];
    @endphp
    <x-json-ld :data="$archiveMonthSchema" />
@endpush

@section('content')
    <section class="af-page-hero">
        <div class="af-shell af-page-hero__grid">
            <div>
                <nav class="af-breadcrumb" aria-label="面包屑">
                    <a href="{{ route('site.home') }}">{{ __('front.nav.home') }}</a>
                    <i data-lucide="chevron-right" aria-hidden="true"></i>
                    <a href="{{ route('site.archive') }}">{{ __('site.archive_title') }}</a>
                    <i data-lucide="chevron-right" aria-hidden="true"></i>
                    <span>{{ $periodLabel }}</span>
                </nav>
                <span class="af-kicker">Monthly archive</span>
                <h1>{{ $periodLabel }}</h1>
                <p>本月发布的智能体实践、内容工程与行业洞察。</p>
            </div>
            <div class="af-page-index">
                <span>Month index</span>
                <strong>{{ $month }}</strong>
                <small>{{ $articles->total() }} 篇已发布内容</small>
            </div>
        </div>
    </section>

    <section class="af-list-body">
        <div class="af-shell">
            <div class="af-list-heading">
                <div><span class="af-kicker">Archive entries</span><h2>{{ $periodLabel }}</h2></div>
                <a href="{{ route('site.archive') }}" class="af-text-link">返回归档 <i data-lucide="arrow-right" aria-hidden="true"></i></a>
            </div>

            <div class="af-resource-grid">
                @forelse($articles as $article)
                    @include('theme.agentforge-dark.partials.article-card', ['article' => $article])
                @empty
                    <div class="af-empty-state af-empty-state--wide">
                        <span>0 resources</span>
                        <h2>{{ __('site.home_empty_title') }}</h2>
                        <p>这个月份没有已发布内容，可以返回完整归档继续浏览。</p>
                    </div>
                @endforelse
            </div>

            <div class="af-pagination">{{ $articles->links('theme.agentforge-dark.partials.pagination') }}</div>
        </div>
    </section>
@endsection
