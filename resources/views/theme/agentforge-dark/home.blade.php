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
            'url' => $canonicalUrl ?? route('site.home'),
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
        $homeArticles = is_object($articles ?? null) && method_exists($articles, 'getCollection')
            ? $articles->getCollection()
            : collect($articles ?? []);
        $isDefaultHome = (bool) ($showHomepageModules ?? false);
        $featuredResources = collect($featuredArticles ?? [])->take(3);
        $hotResources = collect($hotArticles ?? []);
        $categoryCount = $navCategories->count();
        $articleCount = $homeArticles->count();
        $hotCount = $hotResources->count();
        $themeHomepageModules = collect($homepageModules ?? [])
            ->reject(fn ($module) => is_array($module) && ($module['type'] ?? '') === 'lead_form')
            ->values()
            ->all();
        $configuredModules = collect($themeHomepageModules)
            ->filter(fn ($module) => is_array($module) && !empty($module['enabled']));
    @endphp

    @if($isDefaultHome)
        <section class="af-hero">
            <div class="af-shell af-hero__grid">
                <div class="af-hero__content">
                    <div class="af-eyebrow">
                        <span><i data-lucide="zap" aria-hidden="true"></i> AI CONTENT FORGE</span>
                        <span class="af-badge">AgentForge</span>
                    </div>
                    <h1>把 AI 智能体装进<br><span class="af-gradient-text">内容流水线</span></h1>
                    <p class="af-hero__lead">
                        AgentForge 是一个 AI 智能体内容工厂：从知识库、多模型生成、任务编排，
                        到审核发布与多站点分发，把一条 GEO 内容生产链路串成可运营的系统。
                    </p>
                    @if($siteDescription !== '')
                        <p class="af-hero__site-copy">{{ $siteDescription }}</p>
                    @endif
                    <div class="af-hero__actions">
                        <a href="{{ route('site.archive') }}" class="af-button af-button--primary">
                            浏览内容洞察
                            <i data-lucide="arrow-right" aria-hidden="true"></i>
                        </a>
                        <a href="{{ route('site.about') }}" class="af-text-link">
                            了解项目
                            <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div class="af-hero__proof">
                        <span class="af-proof-mark" aria-hidden="true"><i data-lucide="bot"></i></span>
                        <p><strong>演示项目</strong><br>基于 GEOFlow（Apache-2.0）二次创建，核心架构保持不变</p>
                    </div>
                </div>

                <div class="af-hero__visual" aria-hidden="true">
                    <div class="af-pipeline-card">
                        <div class="af-pipeline-card__top">
                            <div class="af-window-dots"><span></span><span></span><span></span></div>
                            <span>AGENT PIPELINE</span>
                            <span class="af-live-state"><i></i> 流程示意</span>
                        </div>
                        <div class="af-pipeline-card__body">
                            <div class="af-pipeline-row is-active">
                                <span class="af-pipeline-row__num">01</span>
                                <i data-lucide="clipboard-list"></i>
                                <div><strong>选题规划</strong><small>标题库 · 关键词矩阵</small></div>
                                <em>Ready</em>
                            </div>
                            <div class="af-pipeline-row">
                                <span class="af-pipeline-row__num">02</span>
                                <i data-lucide="database"></i>
                                <div><strong>知识召回</strong><small>RAG · 向量检索</small></div>
                                <em>Ready</em>
                            </div>
                            <div class="af-pipeline-row">
                                <span class="af-pipeline-row__num">03</span>
                                <i data-lucide="sparkles"></i>
                                <div><strong>智能生成</strong><small>多模型编排</small></div>
                                <em>Ready</em>
                            </div>
                            <div class="af-pipeline-row">
                                <span class="af-pipeline-row__num">04</span>
                                <i data-lucide="shield-check"></i>
                                <div><strong>审核发布</strong><small>事实 · 风险把关</small></div>
                                <em>Ready</em>
                            </div>
                            <div class="af-pipeline-row">
                                <span class="af-pipeline-row__num">05</span>
                                <i data-lucide="send"></i>
                                <div><strong>多端分发</strong><small>Agent · WordPress · API</small></div>
                                <em>Ready</em>
                            </div>
                        </div>
                        <div class="af-pipeline-card__foot">
                            <span><i data-lucide="activity" aria-hidden="true"></i> 5 个阶段 · 全链路可追踪</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="af-stack" aria-label="技术栈">
            <div class="af-shell">
                <div class="af-stack__inner">
                    <span class="af-stack__label">技术底座</span>
                    <div class="af-stack__chips">
                        <span>Laravel 12</span>
                        <span>PHP 8.3+</span>
                        <span>PostgreSQL + pgvector</span>
                        <span>Redis</span>
                        <span>Queue / Horizon</span>
                        <span>Scheduler</span>
                        <span>Reverb</span>
                        <span>Docker Compose</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="pipeline" class="af-section af-pipeline" aria-labelledby="pipeline-title">
            <div class="af-shell">
                <div class="af-section-heading">
                    <span class="af-kicker">Agent Pipeline</span>
                    <h2 id="pipeline-title">一条可运营的智能体内容流水线</h2>
                    <p>从选题到分发，每个阶段都能独立管理，也能通过任务、队列与分发通道串成自动化链路。以下为流程示意。</p>
                </div>
                <div class="af-pipeline-grid">
                    <article class="af-pipeline-stage">
                        <span class="af-pipeline-stage__num">01</span>
                        <i data-lucide="clipboard-list" aria-hidden="true"></i>
                        <h3>选题规划</h3>
                        <p>标题库与关键词库构成可调度的选题矩阵，为生成任务确定方向与目标读者。</p>
                    </article>
                    <article class="af-pipeline-stage">
                        <span class="af-pipeline-stage__num">02</span>
                        <i data-lucide="database" aria-hidden="true"></i>
                        <h3>知识召回</h3>
                        <p>知识库完成结构化切片与向量化，生成时通过 RAG 召回证据并注入提示词。</p>
                    </article>
                    <article class="af-pipeline-stage">
                        <span class="af-pipeline-stage__num">03</span>
                        <i data-lucide="sparkles" aria-hidden="true"></i>
                        <h3>智能生成</h3>
                        <p>接入 OpenAI 兼容接口与 Gemini 原生接口，由队列 Worker 完成正文与元数据生成。</p>
                    </article>
                    <article class="af-pipeline-stage">
                        <span class="af-pipeline-stage__num">04</span>
                        <i data-lucide="shield-check" aria-hidden="true"></i>
                        <h3>审核发布</h3>
                        <p>生成内容进入草稿与逐篇审核，围绕事实、结构、时效与风险把关后再发布。</p>
                    </article>
                    <article class="af-pipeline-stage">
                        <span class="af-pipeline-stage__num">05</span>
                        <i data-lucide="send" aria-hidden="true"></i>
                        <h3>多端分发</h3>
                        <p>内容可同步到本地前台，也可通过 GEOFlow Agent、WordPress REST 与 HTTP API 分发。</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="af-section af-capabilities" aria-labelledby="capabilities-title">
            <div class="af-shell">
                <div class="af-section-heading">
                    <span class="af-kicker">Capabilities</span>
                    <h2 id="capabilities-title">内容工厂的核心能力</h2>
                    <p>围绕知识、生成、审核、分发与分析的完整能力面，均由 AgentForge 后台统一管理。</p>
                </div>
                <div class="af-capability-grid">
                    <article>
                        <i data-lucide="layers" aria-hidden="true"></i>
                        <h3>知识库与 RAG</h3>
                        <p>知识上传、结构化规则切片、向量索引与混合召回，让生成内容有据可依、可引用。</p>
                    </article>
                    <article>
                        <i data-lucide="cpu" aria-hidden="true"></i>
                        <h3>多模型接入</h3>
                        <p>兼容 OpenAI 风格接口与 Gemini 原生接口，Chat 与 Embedding 模型分别调度、失败重试。</p>
                    </article>
                    <article>
                        <i data-lucide="workflow" aria-hidden="true"></i>
                        <h3>任务与队列</h3>
                        <p>调度器扫描、队列消费，生成数量、草稿池、发布节奏与失败重试规则集中配置。</p>
                    </article>
                    <article>
                        <i data-lucide="clipboard-check" aria-hidden="true"></i>
                        <h3>审核与发布</h3>
                        <p>草稿、逐篇审核、发布与回收站构成文章管理闭环，SEO 字段统一维护。</p>
                    </article>
                    <article>
                        <i data-lucide="git-branch" aria-hidden="true"></i>
                        <h3>多站点分发</h3>
                        <p>目标站点包、渠道密钥、静态与伪静态模式，支持 GEOFlow Agent / WordPress / 通用 API。</p>
                    </article>
                    <article>
                        <i data-lucide="radar" aria-hidden="true"></i>
                        <h3>数据与 SEO</h3>
                        <p>内容运营、分发状态与 AI 可见性分析，配合 SEO 元信息、Schema 与站点地图输出。</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="af-section af-stats" aria-labelledby="stats-title">
            <div class="af-shell">
                <div class="af-section-heading af-section-heading--compact">
                    <span class="af-kicker">Live data</span>
                    <h2 id="stats-title">当前站点实时数据</h2>
                    <p>以下数字来自当前站点真实视图数据，随内容发布自动更新。</p>
                </div>
                <div class="af-stats-grid">
                    <article><strong>{{ $categoryCount }}</strong><h3>内容栏目</h3><p>导航中的活跃分类</p></article>
                    <article><strong>{{ $articleCount }}</strong><h3>最新文章</h3><p>当前首页展示的已发布内容</p></article>
                    <article><strong>{{ $hotCount }}</strong><h3>热门洞察</h3><p>标记为热门的重点内容</p></article>
                    <article><strong>5</strong><h3>流水线阶段</h3><p>选题 → 召回 → 生成 → 审核 → 分发</p></article>
                </div>
            </div>
        </section>

        @if($configuredModules->isNotEmpty())
            <section class="af-section af-builder-section" aria-labelledby="builder-title">
                <div class="af-shell">
                    <div class="af-section-heading">
                        <span class="af-kicker">Managed content</span>
                        <h2 id="builder-title">后台配置的首页模块</h2>
                        <p>以下内容来自后台首页模块配置，并继承深色主题的视觉规则。</p>
                    </div>
                </div>
                @include('site.partials.homepage-modules', [
                    'homepageModules' => $themeHomepageModules,
                    'homepageStyle' => $homepageStyle ?? [],
                    'showHomepageModules' => true,
                    'articles' => $articles ?? collect(),
                    'featuredArticles' => $featuredArticles ?? collect(),
                    'hotArticles' => $hotArticles ?? collect(),
                    'leadForms' => $leadForms ?? collect(),
                ])
            </section>
        @endif

        <section class="af-section af-insights" aria-labelledby="insights-title">
            <div class="af-shell">
                <div class="af-section-heading af-section-heading--split">
                    <div>
                        <span class="af-kicker">Ideas &amp; evidence</span>
                        <h2 id="insights-title">智能体与内容工程洞察</h2>
                    </div>
                    <a href="{{ route('site.archive') }}" class="af-text-link">查看全部归档 <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                </div>

                <div class="af-featured-grid">
                    @forelse($featuredResources as $article)
                        @include('theme.agentforge-dark.partials.article-card', ['article' => $article, 'showFeaturedBadge' => true])
                    @empty
                        <article class="af-demo-card">
                            <span>DEMO 01</span>
                            <h3>如何搭建一条 AI 智能体内容流水线</h3>
                            <p>演示资源：发布内容后，精选文章会自动出现在这里。</p>
                            <a href="{{ route('site.archive') }}">浏览内容归档</a>
                        </article>
                        <article class="af-demo-card">
                            <span>DEMO 02</span>
                            <h3>从知识库到 AI 答案的完整闭环</h3>
                            <p>演示资源：用于展示深度报告卡片。</p>
                            <a href="{{ route('site.archive') }}">浏览内容归档</a>
                        </article>
                        <article class="af-demo-card">
                            <span>DEMO 03</span>
                            <h3>深色主题包是如何被实现的</h3>
                            <p>演示资源：用于展示工程实践卡片。</p>
                            <a href="{{ route('site.archive') }}">浏览内容归档</a>
                        </article>
                    @endforelse
                </div>

                <div class="af-latest">
                    <div class="af-latest__heading">
                        <h3>{{ __('site.home_latest') }}</h3>
                        <span>{{ $homeArticles->count() }} 篇</span>
                    </div>
                    <div class="af-latest__list">
                        @forelse($homeArticles->take(5) as $article)
                            <a href="{{ route('site.article', $article->slug) }}">
                                <span class="af-latest__index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <small>{{ $article->category?->name ?? __('front.nav.all_articles') }}</small>
                                    <strong>{{ $article->title }}</strong>
                                </div>
                                <time datetime="{{ ($article->published_at ?? $article->created_at)?->toAtomString() }}">{{ ($article->published_at ?? $article->created_at)?->format('Y.m.d') }}</time>
                                <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                            </a>
                        @empty
                            <div class="af-empty-state">
                                <span>Content runway</span>
                                <h3>发布文章后，最新洞察会自动出现在这里</h3>
                                <p>当前主题已接入文章、分类与归档数据。</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <section class="af-section af-cta" aria-labelledby="cta-title">
            <div class="af-shell af-cta__inner">
                <div>
                    <span class="af-kicker">Get started</span>
                    <h2 id="cta-title">从一条智能体内容流水线开始</h2>
                    <p>了解 AgentForge 的定位、能力与二次创建声明，或直接浏览站内洞察。</p>
                </div>
                <div class="af-cta__actions">
                    <a href="{{ route('site.about') }}" class="af-button af-button--primary">关于 AgentForge <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                    <a href="{{ route('site.archive') }}" class="af-button af-button--ghost">浏览归档</a>
                </div>
            </div>
        </section>
    @else
        <section class="af-results">
            <div class="af-shell">
                <div class="af-results__header">
                    <span class="af-kicker">
                        @if($search !== '')
                            Search results
                        @elseif($categoryMissing)
                            Category status
                        @elseif($category)
                            Category
                        @else
                            Resource library
                        @endif
                    </span>
                    <h1>{{ $viewTitle }}</h1>
                    <p>{{ $pageDescription }}</p>
                    <form method="get" action="{{ route('site.home') }}" class="af-results__search" role="search">
                        <label class="af-sr-only" for="af-result-search">{{ __('site.search_placeholder') }}</label>
                        <input id="af-result-search" type="search" name="search" value="{{ $search }}" placeholder="{{ __('site.search_placeholder') }}">
                        <button type="submit">{{ __('site.search_button') }}</button>
                    </form>
                </div>

                <div class="af-resource-grid">
                    @forelse($articles as $article)
                        @include('theme.agentforge-dark.partials.article-card', ['article' => $article])
                    @empty
                        <div class="af-empty-state af-empty-state--wide">
                            <span>0 results</span>
                            <h2>{{ __('site.home_empty_title') }}</h2>
                            <p>尝试使用更简短的关键词，或返回内容归档继续浏览。</p>
                            <a href="{{ route('site.archive') }}" class="af-text-link">查看归档 <i data-lucide="arrow-right" aria-hidden="true"></i></a>
                        </div>
                    @endforelse
                </div>

                <div class="af-pagination">{{ $articles->links('theme.agentforge-dark.partials.pagination') }}</div>
            </div>
        </section>
    @endif
@endsection
