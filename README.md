# AgentForge · AI 智能体内容工厂

> 基于 [GEOFlow](https://github.com/yaojingang/GEOFlow)（Apache-2.0）的**二次创建**项目：
> 保留原项目核心架构，重构品牌、前台深色主题与演示内容，用于展示 AI 智能体内容生产流水线的完整产品化改造。

> 仓库地址：**[zjh847/agentforge](https://github.com/zjh847/agentforge)**

AgentForge 把「选题规划 → 知识召回 → 智能生成 → 审核发布 → 多端分发」组织成一条可运营的
**Agent 内容流水线**：知识库与 RAG 提供依据，多模型完成生成，队列与任务系统负责调度，
人工审核守住质量门，再通过 GEOFlow Agent / WordPress / 通用 API 分发给多个站点。

## 本项目做了什么（二次创建范围）

| 维度 | 说明 |
| --- | --- |
| 品牌 | 站点更名为 **AgentForge**，定位为 AI 智能体内容工厂 |
| 主题 | 新增全新深色科技风主题包 [`agentforge-dark`](resources/views/theme/agentforge-dark/)：manifest / tokens / mapping + Blade + CSS |
| 首页叙事 | Agent 流水线可视化（纯主题层实现，未新增后端能力） |
| 内容 | 演示内容全面重构：5 个栏目 × 10 篇 = 50 篇原创中文文章 |
| 合规 | 保留原项目 LICENSE 与版权声明，改造均在 Apache-2.0 许可范围内 |

## 核心能力

- **知识库与 RAG**：结构化规则切片、向量索引与混合召回，生成内容可溯源。
- **多模型接入**：OpenAI 兼容接口与 Gemini 原生接口，Chat / Embedding 分别调度、失败重试。
- **任务与队列**：调度器扫描、队列消费，生成数量、草稿池与发布节奏集中配置。
- **审核与发布**：草稿、逐篇审核、发布与回收站构成文章管理闭环。
- **多站点分发**：GEOFlow Agent、WordPress REST 与通用 HTTP API 三类通道。
- **数据与 SEO**：内容运营、AI 可见性分析，SEO 元信息、Schema 与站点地图输出。
- **主题系统**：后台一键切换主题，主题包契约化（manifest / tokens / mapping）。

## 创新点

1. **全新深色科技风主题包**：与默认纯白企业主题视觉完全区分，完整遵循主题契约，可在后台发现与切换。
2. **Agent 流水线首页叙事**：只靠主题模板与现有视图数据，把五阶段流水线做成访客一眼能懂的"内容工厂"。
3. **内容体系重构**：围绕 AI 智能体与内容工程重新规划栏目与 50 篇演示文章，站点演示完整自洽。

## 快速开始

### 方式一：Docker（推荐）

```bash
cp .env.example .env
# 按需修改：SITE_NAME / APP_URL / DB_DATABASE / GEOFLOW_DEFAULT_THEME 等
docker compose build
docker compose up -d
```

- 前台：http://localhost:18082（由 `APP_PORT` 控制）
- 后台：http://localhost:18082/geo_admin/login（前缀由 `ADMIN_BASE_PATH` 控制）
- 首次启动 `init` 容器会自动执行迁移、安装与演示内容导入

### 方式二：本地 PHP

```bash
composer install --no-interaction --prefer-dist
php artisan key:generate
GEOFLOW_SECURITY_FRESH_INSTALL_CONFIRMED=true php artisan migrate --force
php artisan geoflow:install
php artisan storage:link
php artisan serve --host=127.0.0.1 --port=8080
```

> 环境要求：PHP 8.3+、PostgreSQL（推荐 pgvector）、Redis、Composer 2.x。

## 技术栈

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-blue)](https://www.php.net/)
[![Laravel](https://img.shields.io/badge/Laravel-12-red)](https://laravel.com/)
[![PostgreSQL](https://img.shields.io/badge/Database-PostgreSQL-336791)](https://www.postgresql.org/)
[![Docker](https://img.shields.io/badge/Docker-Compose-blue)](https://docs.docker.com/compose/)
[![License](https://img.shields.io/badge/License-Apache--2.0-blue.svg)](LICENSE)

| 层 | 技术 |
| --- | --- |
| 应用层 | Laravel 12、Blade、PHP 8.3+ |
| 数据层 | PostgreSQL（pgvector）、Redis |
| 运行层 | Scheduler、Queue、Horizon、Reverb |
| 部署层 | Docker Compose、Nginx、PHP-FPM |

## 目录速览

```text
resources/views/theme/agentforge-dark/   # 全新深色主题包（本次改造核心）
public/themes/agentforge-dark/           # 主题运行时资源（theme.css / theme.js）
database/seeders/data/frontend-reference-v1/  # 50 篇演示文章与栏目种子
PLAN.md                                  # 改造计划（grill 锁定）
PLAN-REVIEW-LOG.md                       # 计划对抗式审查日志
```

## 开源合规声明

本项目是 [GEOFlow](https://github.com/yaojingang/GEOFlow)（Apache-2.0）的二次创建：

- 保留原项目 [LICENSE](LICENSE) 与版权声明；
- 未改动核心架构（Laravel 后端、AI 生成、队列调度与多站点分发链路）；
- 改造集中在品牌、主题与演示内容层；
- 仓库内未复制任何原项目品牌素材，演示内容均为原创。

## 相关文档

- [PLAN.md](PLAN.md)：改造计划与关键决策
- [PLAN-REVIEW-LOG.md](PLAN-REVIEW-LOG.md)：两轮对抗式审查记录
- `docs/`：部署与运维文档（沿用原项目文档体系）

## License

[Apache License 2.0](LICENSE)。二次创建项目，请保留对原项目 GEOFlow 的版权与许可声明。
