@php
    $agentForgeRepositoryUrl = 'https://github.com/zjh847/agentforge';
    $originalProjectUrl = 'https://github.com/yaojingang/GEOFlow';
@endphp

<footer class="af-footer">
    <div class="af-shell">
        <div class="af-footer__grid">
            <div class="af-footer__brand">
                <span class="af-footer__mark" aria-hidden="true"><i data-lucide="zap"></i></span>
                <strong>{{ $siteName }}</strong>
                <p>AI 智能体内容工厂：把知识库、生成任务、审核发布与多站点分发串成一条可运营的流水线。</p>
            </div>
            <div class="af-footer__col">
                <span class="af-footer__label">内容</span>
                @foreach($navCategories->take(5) as $categoryItem)
                    <a href="{{ route('site.category', $categoryItem->slug) }}">{{ $categoryItem->name }}</a>
                @endforeach
            </div>
            <div class="af-footer__col">
                <span class="af-footer__label">资源</span>
                <a href="{{ route('site.archive') }}">{{ __('site.archive_title') }}</a>
                <a href="{{ route('site.about') }}">关于 AgentForge</a>
                <a href="{{ route('site.home') }}#pipeline">Agent 流水线</a>
            </div>
            <div class="af-footer__col">
                <span class="af-footer__label">开源</span>
                <a href="{{ $agentForgeRepositoryUrl }}" target="_blank" rel="noopener noreferrer">AgentForge 仓库</a>
                <a href="{{ $originalProjectUrl }}" target="_blank" rel="noopener noreferrer">原项目 GEOFlow</a>
            </div>
        </div>

        <div class="af-footer__bottom">
            <div>
                {{ $footerCopyright !== '' ? $footerCopyright : '© '.date('Y').' '.$siteName.'. All rights reserved.' }}
                @include('site.partials.footer-filing')
            </div>
            <span>Built with AgentForge · 基于 GEOFlow（Apache-2.0）二次创建</span>
        </div>
    </div>
</footer>
