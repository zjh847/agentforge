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
        $collectionSchema = [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'CollectionPage',
            'name' => $pageTitle,
            'description' => $pageDescription,
            'url' => $canonicalUrl ?? route('site.category', $category->slug),
            'mainEntity' => [
                $schemaAtType => 'ItemList',
                'itemListElement' => $schemaItems,
            ],
        ];
    @endphp
    <x-json-ld :data="$collectionSchema" />
@endpush

@section('content')
    @php
        $categoryNavItems = isset($navCategories) ? collect($navCategories) : collect([$category]);
    @endphp

    <section class="af-page-hero af-category-hero">
        <div class="af-shell af-page-hero__grid">
            <div>
                <span class="af-kicker">Category</span>
                <h1>{{ $category->name }}</h1>
                <p>{{ trim((string) $category->description) !== '' ? $category->description : $pageDescription }}</p>
            </div>
            <div class="af-page-index" aria-label="共 {{ $articles->total() }} 篇文章">
                <strong>{{ $articles->total() }}</strong>
                <span>篇文章</span>
            </div>
        </div>
    </section>

    <section class="af-list-body">
        <div class="af-shell">
            @if($categoryNavItems->count() > 1)
                <nav class="af-chip-nav" aria-label="{{ __('front.nav.categories') }}">
                    <span>浏览分类</span>
                    @foreach($categoryNavItems as $categoryItem)
                        <a href="{{ route('site.category', $categoryItem->slug) }}" class="{{ $categoryItem->slug === $category->slug ? 'is-active' : '' }}">{{ $categoryItem->name }}</a>
                    @endforeach
                </nav>
            @endif

            @if(collect($hotArticles ?? [])->isNotEmpty())
                <div class="af-category-hot">
                    <div class="af-category-hot__label">
                        <i data-lucide="flame" aria-hidden="true"></i>
                        <span>热门洞察</span>
                    </div>
                    @foreach(collect($hotArticles)->take(3) as $hotArticle)
                        <a href="{{ route('site.article', $hotArticle->slug) }}">
                            <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <strong>{{ $hotArticle->title }}</strong>
                            <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="af-list-heading">
                <h2>全部文章</h2>
            </div>

            <div class="af-resource-grid">
                @forelse($articles as $article)
                    @include('theme.agentforge-dark.partials.article-card', [
                        'article' => $article,
                        'cardVariant' => 'category-card',
                    ])
                @empty
                    <div class="af-empty-state af-empty-state--wide">
                        <h2>{{ __('site.home_empty_title') }}</h2>
                        <p>发布内容后，文章会显示在这里。</p>
                    </div>
                @endforelse
            </div>

            @if($articles->hasPages())
                <div class="af-pagination">
                    {{ $articles->links('theme.agentforge-dark.partials.pagination') }}
                </div>
            @endif
        </div>
    </section>
@endsection
