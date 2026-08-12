@php
    $pageTitle = '关于 AgentForge - '.$siteTitle;
    $pageDescription = 'AgentForge 是基于 GEOFlow（Apache-2.0）二次创建的 AI 智能体内容工厂演示项目，保留核心架构，重构品牌、主题与演示内容。';
    $pageKeywords = 'AgentForge,AI 智能体,GEO,内容工程,RAG,多站点分发,二次创建';
    $agentForgeRepositoryUrl = 'https://github.com/zjh847/agentforge';
    $originalProjectUrl = 'https://github.com/yaojingang/GEOFlow';
@endphp

@extends('theme.agentforge-dark.layout')

@section('bodyClass', 'af-body--article af-body--about')

@push('head')
    @php
        $schemaAtContext = chr(64).'context';
        $schemaAtType = chr(64).'type';
        $aboutSchema = [
            $schemaAtContext => 'https://schema.org',
            $schemaAtType => 'AboutPage',
            'name' => '关于 AgentForge',
            'description' => $pageDescription,
            'url' => $canonicalUrl ?? route('site.about'),
            'mainEntity' => [
                $schemaAtType => 'SoftwareApplication',
                'name' => 'AgentForge',
                'applicationCategory' => 'BusinessApplication',
                'operatingSystem' => 'Web',
            ],
        ];
    @endphp
    <x-json-ld :data="$aboutSchema" />
@endpush

@section('content')
    <article class="af-article af-about">
        <header class="af-article-hero">
            <div class="af-article-shell">
                <span class="af-kicker">Open source · Secondary creation</span>
                <h1>关于 AgentForge</h1>
                <p class="af-article-hero__excerpt">
                    AgentForge 是一个「AI 智能体内容工厂」演示项目：基于开源项目 GEOFlow 二次创建，
                    保留其核心架构，重构了品牌、前台主题与演示内容。
                </p>
                <div class="af-about-hero__actions">
                    <a href="{{ $originalProjectUrl }}" class="af-button af-button--primary" target="_blank" rel="noopener noreferrer">
                        查看原项目 GEOFlow <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                    </a>
                    <a href="{{ $agentForgeRepositoryUrl }}" class="af-button af-button--ghost" target="_blank" rel="noopener noreferrer">
                        AgentForge 仓库 <i data-lucide="arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </header>

        <div class="af-article-layout">
            <div class="af-prose">
                <h2 id="about-purpose">这个项目想表达什么</h2>
                <p>
                    智能体正在改变内容生产方式。AgentForge 把「选题 → 知识召回 → 智能生成 → 审核发布 →
                    多端分发」组织成一条可运营的流水线，让团队从单次创作转向可配置、可调度、可追踪的内容系统。
                </p>

                <blockquote class="af-about-principle">
                    <strong>知识库建设始终排在流水线的最前面。</strong>
                    <span>稳定、完整、可核验的资料，决定了后续生成、审核、发布与分析的质量上限。</span>
                </blockquote>

                <h2 id="about-secondary">二次创建声明</h2>
                <p>
                    本项目是 <a href="{{ $originalProjectUrl }}" target="_blank" rel="noopener noreferrer">GEOFlow</a>
                    （Apache-2.0）的二次创建：未改动其核心架构（Laravel 后端、AI 生成、队列调度与多站点分发链路），
                    主要改造点包括品牌重塑、全新深色科技风主题包与演示内容重构。仓库保留原项目 LICENSE 与版权声明，
                    所有改造均在许可范围内完成。
                </p>

                <ul>
                    <li><strong>品牌</strong>：站点更名为 AgentForge，定位为 AI 智能体内容工厂。</li>
                    <li><strong>主题</strong>：新增 <code>agentforge-dark</code> 主题包（manifest / tokens / mapping + Blade + CSS）。</li>
                    <li><strong>内容</strong>：替换全部演示文章，围绕智能体与内容工程重构栏目体系。</li>
                </ul>

                <h2 id="about-pipeline">一条完整的内容流水线</h2>
                <ol class="af-about-flow">
                    <li><span>01</span><div><strong>选题规划</strong><p>标题库、关键词库与分类体系构成可调度的选题矩阵。</p></div></li>
                    <li><span>02</span><div><strong>知识召回</strong><p>知识库切片与向量化，生成时通过 RAG 召回证据。</p></div></li>
                    <li><span>03</span><div><strong>智能生成</strong><p>多模型编排完成正文、标题与元数据生成。</p></div></li>
                    <li><span>04</span><div><strong>审核发布</strong><p>草稿、逐篇审核、发布与回收构成管理闭环。</p></div></li>
                    <li><span>05</span><div><strong>多端分发</strong><p>同步到本地前台，或分发到目标站点与 API 通道。</p></div></li>
                </ol>

                <h2 id="about-capabilities">核心能力</h2>
                <dl class="af-about-capabilities">
                    <div><dt>知识库与 RAG</dt><dd>结构化切片、向量索引与混合召回，生成内容有据可依。</dd></div>
                    <div><dt>多模型接入</dt><dd>OpenAI 兼容接口与 Gemini 原生接口，Chat / Embedding 分别调度。</dd></div>
                    <div><dt>任务与队列</dt><dd>调度器与队列编排生成任务，失败重试与发布节奏可控。</dd></div>
                    <div><dt>审核与发布</dt><dd>草稿、逐篇审核、发布与回收站统一管理。</dd></div>
                    <div><dt>多站点分发</dt><dd>GEOFlow Agent、WordPress REST 与通用 HTTP API 通道。</dd></div>
                    <div><dt>数据与 SEO</dt><dd>内容运营与 AI 可见性分析，SEO 元信息与结构化数据输出。</dd></div>
                </dl>

                <h2 id="about-stack">技术底座</h2>
                <dl class="af-about-stack">
                    <div><dt>应用层</dt><dd>Laravel 12、Blade、PHP 8.3+</dd></div>
                    <div><dt>数据层</dt><dd>PostgreSQL、pgvector、Redis</dd></div>
                    <div><dt>运行层</dt><dd>Scheduler、Queue、Horizon、Reverb</dd></div>
                    <div><dt>部署层</dt><dd>Docker Compose、Nginx、PHP-FPM</dd></div>
                </dl>

                <h2 id="about-open-source">从开源仓库开始</h2>
                <p>
                    代码、部署文档与主题包都已开源在
                    <a href="{{ $agentForgeRepositoryUrl }}" target="_blank" rel="noopener noreferrer">GitHub 仓库</a>。
                    本项目保留对 GEOFlow 的版权与许可声明，改造均在 Apache-2.0 许可范围内完成。
                </p>
            </div>
        </div>
    </article>
@endsection
