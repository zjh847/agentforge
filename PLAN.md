# Plan: AgentForge — GEOFlow 二次创建改造（主题层）

_Locked via grill — by Codex + 用户_

## Goal

将开源项目 GEOFlow（Laravel 架构的 GEO 智能内容工程与多站点分发系统）二次创建为独立品牌 **AgentForge**：
不改动后端架构、路由、AI 生成、队列与分发链路，仅在前台主题层与演示内容层完成改造。
产出包括一套全新原创深色科技风主题包（`agentforge-dark`）、"AI 智能体内容工厂"首页叙事、
AgentForge 主题演示文章、重写后的 README 与开源合规声明。最终代码位于
`C:\Users\Administrator\WorkBuddy\GEO项目改造`，由用户自行上传 GitHub。

## Approach

1. 复制 GEOFlow 代码库到 `GEO项目改造`（排除 `.git`、`docker-data`、`.env`，保留 `vendor` 以保证可运行），初始化全新 git 仓库。
2. 品牌化：`.env` 设置 `SITE_NAME=AgentForge`，站点设置写入新站名/副标题/描述，默认主题指向新主题。
3. 新建主题包 `agentforge-dark`：
   - `resources/views/theme/agentforge-dark/{manifest.json,tokens.json,mapping.json}`
   - Blade 模板：`layout/home/category/article/archive-index/archive-month/about` + `partials/header|footer|article-card|pagination`
   - `assets/theme.css` 与 `public/themes/agentforge-dark/theme.css`
   - 深色科技风（Linear/Stripe 质感）：暗色背景、青紫渐变强调色、卡片系统、响应式。
4. 首页 "Agent 流水线" 叙事直接落在主题 `home.blade.php`（静态主题文案 + 视图真实数据，不新增后端能力）：
   - 自定义 hero：AgentForge 定位语
   - 静态流水线图：选题 → 召回 → 生成 → 审核 → 分发
   - 核心能力卡：知识库 RAG、多模型调度、任务编排、审核发布、多站点分发
   - 保留 GEOFlow 标准首页区块（搜索、栏目、最新文章）以展示真实内容
   - 另附 `homepage-design.json`（hero / metric_band / feature_grid / chart_band / article_collection / cta_band）
     作为可选导入包，导入需用户确认（走后台导入流程，不自动提交）。
5. 演示内容：将 50 篇 GEOFlow 参考文章替换为 **50 篇** AgentForge 主题中文文章
   （5 栏目 × 10 篇；`FrontendReferenceSeeder` 强制校验正好 50 篇，为不动后端代码而保持 50 篇规模），栏目为
   `agent-practices`（智能体实战）/ `geo-cases`（GEO 案例）/ `content-engineering`（内容工程）/
   `product-updates`（产品动态）/ `industry-views`（行业观察）。
6. 主题激活：全新数据库安装后，`active_theme` 会被安装命令写成 `geoflow-template-21-enterprise-signature`，
   需在安装后通过 `site_settings` 的一次性数据更新切换为 `agentforge-dark`（运行期操作，实施时向用户确认）；
   `.env` 同时设置 `GEOFLOW_DEFAULT_THEME=agentforge-dark` 作为兜底。
7. README 重写：AgentForge 定位、功能、快速开始、二次创建声明（GEOFlow，Apache-2.0，保留 LICENSE）。
8. 验证：Blade 编译检查、路由清单核对、本地预览；新内容仅在全新数据库安装时生效（fresh install seed），
   演示分析种子数据中的品牌名同步改为 AgentForge；如涉及新数据库初始化，单独确认后再执行。
9. GitHub 准备：git 初始化、.gitignore 校验（确认排除 docker-data 等运行产物）、初始 commit（推送由用户自行完成）。

## Key decisions & tradeoffs

- 主题 ID 定为 `agentforge-dark`（符合 `^[a-zA-Z0-9_-]+$` 主题契约）。
- 全新原创主题，而非直接启用现有 27 个主题之一：视觉差异化最大，简历叙事价值最高。
- 创新点 = Agent 流水线首页可视化：只用 homepage builder 现有模块与静态主题文案，满足"架构不变"约束。
- 流水线叙事放在主题模板内（静态文案 + 视图数据），不依赖 homepage_modules 导入：
  全新安装默认无 homepage_modules，`showHomepageModules=false`，若依赖导入则首页叙事可能不展示。
- 演示文章改为 50 篇新写内容（原计划 10-12 篇）：`FrontendReferenceSeeder` 硬校验
  `count(articles) === 50`，保持 50 篇可避免改动后端代码，且站点演示更饱满。
- 后台/管理端保留原 GEOFlow 文案，不做全局改名：控制改动面与回归风险，前台品牌完全独立。
- README 明示"基于 GEOFlow 的二次创建"并保留 Apache-2.0 LICENSE：开源合规且体现专业性。
- 复制排除 `docker-data`（数据库实例数据）与 `.env`（含密钥）；保留 `vendor`（约 109MB）保证开箱可运行。
- 激活走"安装后一次性 site_settings 数据更新"而非改安装命令：不改动后端代码，仅运行期数据操作。

## Risks / open questions

- 本地预览需要数据库；新库初始化属运行期操作，实施时单独向用户确认。
- 若站点设置中出现 `site_name` 记录，其优先级高于 `.env` 的 `SITE_NAME`（`SiteLayoutComposer` 先读设置）；
  全新安装默认无该记录，`.env` 兜底生效，属于预期行为。
- 后台部分界面仍显示 GEOFlow 字样：属于预期范围边界，前台品牌不受影响。
- `assets/theme.css` 与 `public/themes/*/theme.css` 双份资源的权威性：以主题 layout 实际加载路径为准。
- GitHub 推送需要用户自己的账号与授权，本次只准备仓库，不执行推送。

## Out of scope

- 后端控制器 / 模型 / 迁移 / 路由 / AI 生成 / 队列 / 分发链路的任何改动。
- 后台管理端全局品牌替换。
- 线上部署或运行期数据变更（除非用户另行明确确认）。
- GitHub 仓库创建与推送（用户自行操作）。
