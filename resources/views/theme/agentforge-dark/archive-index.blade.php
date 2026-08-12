@extends('theme.agentforge-dark.layout')

@push('head')
    @php
        $schemaAtContext = chr(64).'context';
        $schemaAtType = chr(64).'type';
        $archiveSchema = [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'CollectionPage',
            'name' => $pageTitle,
            'description' => $pageDescription,
            'url' => $canonicalUrl ?? route('site.archive'),
        ];
    @endphp
    <x-json-ld :data="$archiveSchema" />
@endpush

@section('content')
    @php
        $archiveGroups = collect($archives ?? [])->groupBy('year');
        $archiveTotal = collect($archives ?? [])->sum('count');
    @endphp

    <section class="af-page-hero">
        <div class="af-shell af-page-hero__grid">
            <div>
                <nav class="af-breadcrumb" aria-label="面包屑">
                    <a href="{{ route('site.home') }}">{{ __('front.nav.home') }}</a>
                    <i data-lucide="chevron-right" aria-hidden="true"></i>
                    <span>{{ __('site.archive_title') }}</span>
                </nav>
                <span class="af-kicker">Archive ledger</span>
                <h1>{{ __('site.archive_title') }}</h1>
                <p>按时间浏览 AgentForge 的智能体实践、内容工程与行业洞察。</p>
            </div>
            <div class="af-page-index">
                <span>Archive</span>
                <strong>{{ $archiveGroups->count() }}</strong>
                <small>{{ $archiveTotal }} 篇已发布内容</small>
            </div>
        </div>
    </section>

    <section class="af-list-body">
        <div class="af-shell">
            <div class="af-archive-ledger">
                @forelse($archiveGroups as $year => $yearArchives)
                    <article>
                        <div class="af-archive-year">
                            <span>Year</span>
                            <strong>{{ $year }}</strong>
                            <small>{{ collect($yearArchives)->sum('count') }} 篇内容</small>
                        </div>
                        <div class="af-archive-months">
                            @foreach($yearArchives as $archive)
                                <a href="{{ route('site.archive.month', ['year' => $archive['year'], 'month' => $archive['month']]) }}">
                                    <span>{{ $archive['month'] }}</span>
                                    <strong>{{ $archive['count'] }} 篇内容</strong>
                                    <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                                </a>
                            @endforeach
                        </div>
                    </article>
                @empty
                    <div class="af-empty-state af-empty-state--wide">
                        <span>Archive runway</span>
                        <h2>{{ __('site.home_empty_title') }}</h2>
                        <p>发布文章后，归档会按年份和月份自动组织。</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
