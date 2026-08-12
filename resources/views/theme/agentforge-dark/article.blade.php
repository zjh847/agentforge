@extends('theme.agentforge-dark.layout')

@section('bodyClass', 'af-body--article')

@push('head')
    @php
        $schemaAtContext = chr(64).'context';
        $schemaAtType = chr(64).'type';
        $schemaAtId = chr(64).'id';
        $articleSchema = [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'Article',
            'headline' => $article->title,
            'description' => $pageDescription,
            'datePublished' => optional($article->published_at ?? $article->created_at)->toAtomString(),
            'dateModified' => optional($article->updated_at ?? $article->published_at ?? $article->created_at)->toAtomString(),
            'mainEntityOfPage' => [
                $schemaAtType => 'WebPage',
                $schemaAtId => $canonicalUrl ?? route('site.article', $article->slug),
            ],
            'author' => [
                $schemaAtType => 'Person',
                'name' => $article->author?->name ?? $siteTitle,
            ],
            'publisher' => [
                $schemaAtType => 'Organization',
                'name' => $siteTitle,
            ],
            'articleSection' => $article->category?->name,
            'keywords' => $tags,
        ];
    @endphp
    @if($article->category)
        <meta property="article:section" content="{{ $article->category->name }}">
    @endif
    <x-json-ld :data="$articleSchema" />
@endpush

@section('content')
    <article class="af-article">
        <header class="af-article-hero">
            <div class="af-article-shell">
                <span class="af-kicker">{{ $article->category?->name ?? 'Insight' }}</span>
                <h1>{{ $article->title }}</h1>
                @if($excerptPlain !== '')
                    <p class="af-article-hero__excerpt">{{ $excerptPlain }}</p>
                @endif
                <div class="af-article-byline" aria-label="文章信息">
                    <span>{{ $article->author?->name ?? $siteTitle }}</span>
                    <time datetime="{{ optional($article->published_at ?? $article->created_at)->toDateString() }}">
                        {{ ($article->published_at ?? $article->created_at)?->format('Y.m.d') }}
                    </time>
                    <span>{{ (int) $article->view_count }} 次阅读</span>
                </div>
            </div>
        </header>

        <div class="af-article-layout">
            <div id="af-article-content" class="af-prose" data-af-article-content>
                {!! $contentHtml !!}

                @if(!empty($tags))
                    <div class="af-tag-list">
                        @foreach($tags as $tag)
                            <span>{{ $tag }}</span>
                        @endforeach
                    </div>
                @endif

                @if($stickyAd)
                    @php
                        $stickyAdTitle = is_array($stickyAd)
                            ? trim((string) ($stickyAd['title'] ?? ''))
                            : trim((string) ($stickyAd->title ?? ''));
                    @endphp
                    <section class="af-article-cta">
                        @if(is_array($stickyAd) && trim((string) ($stickyAd['badge'] ?? '')) !== '')
                            <span class="af-kicker">{{ $stickyAd['badge'] }}</span>
                        @endif
                        @if($stickyAdTitle !== '')
                            <h2>{{ $stickyAdTitle }}</h2>
                        @endif
                        @if(is_array($stickyAd))
                            <p>{{ $stickyAd['copy'] ?? '' }}</p>
                            @if(trim((string) ($stickyAd['button_text'] ?? '')) !== '')
                                <a href="{{ $stickyAd['button_url'] ?? '#' }}" class="af-button af-button--primary">
                                    {{ $stickyAd['button_text'] }}
                                </a>
                            @endif
                        @else
                            {!! $stickyAd->content_html !!}
                        @endif
                    </section>
                @endif
            </div>
        </div>
    </article>

    @if($relatedArticles->isNotEmpty())
        <section class="af-related">
            <div class="af-shell">
                <div class="af-list-heading">
                    <h2>{{ __('site.article_related') }}</h2>
                </div>
                <div class="af-related__grid">
                    @foreach($relatedArticles as $related)
                        <a href="{{ route('site.article', $related->slug) }}">
                            <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <strong>{{ $related->title }}</strong>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
