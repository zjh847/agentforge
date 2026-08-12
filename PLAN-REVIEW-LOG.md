# Plan Review Log: AgentForge — GEOFlow 二次创建改造

Act 1 (grill) complete — plan locked with the user. MAX_ROUNDS=2.

> Reviewer note: 本会话运行在 Codex 桌面环境，没有独立的 Codex CLI 会话可做跨模型审查；
> Act 2 由同一模型以对抗式审查者身份执行（全程只读、不修改任何代码），批判与裁决如实记录如下。

## Round 1 — Codex（对抗式审查）

对 `PLAN.md` 的审查发现以下实质问题：

1. **主题激活路径不成立（高）**：全新数据库安装时，`GeoFlowInstallCommand` 会把
   `site_settings.active_theme` 写成 `geoflow-template-21-enterprise-signature`；
   `SiteThemeViewResolver` 优先读 `active_theme`，`.env` 的 `GEOFLOW_DEFAULT_THEME`
   只在 `active_theme` 为空时兜底。因此仅改 `.env` 无法让 `agentforge-dark` 生效，
   计划必须补上"安装后一次性切换 active_theme"这一步。
2. **首页叙事依赖了不可靠的状态（高）**：原计划把流水线叙事挂在 homepage builder 模块上，
   但全新安装默认没有 `homepage_modules`，`showHomepageModules=false`，且 builder 导入是
   需要登录后台的认证操作。若依赖导入，演示站点可能根本不显示创新点。应把流水线视觉
   直接放进主题 `home.blade.php`（静态文案 + 视图数据），导入包降级为可选项。
3. **演示内容只在全新安装生效（中）**：50 篇参考文章由 `FrontendReferenceSeeder` 在
   fresh install 时写入；若新项目复用旧库则看不到新内容。计划需明确"新内容依赖全新数据库安装"，
   且 `AiVisibilityDemoSeeder` 中硬编码的品牌源名 `GEOFlow` 需同步改为 `AgentForge`（数据级改动）。
4. **.gitignore 覆盖不完整（中）**：Laravel 默认忽略 `/vendor`、`/node_modules`、`.env`，
   但 `docker-data/` 属运行产物，需确认已排除，避免 60MB+ 数据库实例数据被推上 GitHub。
5. **站点名称优先级（低）**：`site_settings.site_name` 存在时优先于 `.env` 的 `SITE_NAME`
   （`SiteLayoutComposer` 行为）。全新安装无该记录，`.env` 兜底生效；需在文档中写明。
6. **文件编码（低）**：新写的 Markdown 与种子内容必须为 UTF-8，避免 PowerShell/编辑器
   写出乱码（现仓库文件本身是 UTF-8）。

VERDICT: REVISE

### Codex's response（最终仲裁）

采纳 1-4 与 6；第 5 条作为已知行为写进 `Risks`（不改变方案，避免额外数据写入）。

- 采纳 1：新增实施步骤 6「主题激活」——安装后一次性更新 `site_settings.active_theme`，
  `.env` 设置 `GEOFLOW_DEFAULT_THEME` 作为兜底；不改任何后端代码。
- 采纳 2：首页流水线叙事改为主题模板内置（`home.blade.php` 静态区块 + 视图数据），
  `homepage-design.json` 降级为可选导入包（导入需用户确认）。
- 采纳 3：明确"新演示内容仅在全新数据库安装时写入"，并在实施时同步改
  `AiVisibilityDemoSeeder` 的品牌源名为 `AgentForge`。
- 采纳 4：git 初始化时核对并补充 `.gitignore`（`docker-data/` 等运行产物）。
- 采纳 6：所有新文件以 UTF-8 写入。

`PLAN.md` 已按上述裁决修订。

## Round 2 — Codex（复审）

复核修订后的 `PLAN.md`：

- 激活路径：已补"安装后一次性 site_settings 更新 + env 兜底"，成立。
- 首页叙事：已改为主题模板内置（静态 + 视图数据），不依赖认证导入，成立。
- 演示内容：已明确依赖全新数据库安装，品牌源数据同步改名，成立。
- .gitignore：已纳入实施步骤 9 的核对项，成立。
- 站点名称优先级：已记入 Risks 为已知行为，可接受。
- 编码：已纳入修订说明，成立。

未发现新的实质缺陷；剩余事项均为运行期操作，需在实施时逐项向用户确认（新建数据库、
主题激活、可选首页导入）。方案可以在用户签字后开始实施。

VERDICT: APPROVED

## Act 3 — Build notes（实施记录）

方案已按用户签字实施，实际执行与计划的差异记录如下：

1. **演示内容规模**：计划为 10-12 篇，实施时为 50 篇（5 栏目 × 10 篇）。
   原因：`FrontendReferenceSeeder::manifest()` 硬校验 `count($manifest['articles']) === 50`，
   为避免改动任何后端代码，保持 50 篇规模；站点演示也因此更完整。
2. **主题激活**：全新安装仍会把 `active_theme` 写为 `geoflow-template-21-enterprise-signature`，
   需在安装后执行一次 `site_settings` 数据更新切换为 `agentforge-dark`（运行期操作，待用户确认后执行）。
3. **验证方式**：宿主无 PHP，复用运行中 `geoflow-app` 镜像做一次性容器挂载验证：
   `php artisan view:cache` 编译通过（全部 Blade 含新主题）、`route:list` 路由正常、
   主题发现脚本识别 28 个主题（含 `agentforge-dark`，`has_home_template=true`）。
4. **品牌化**：`.env` 与 `.env.example` 均改为 AgentForge 站点名、深色默认主题与独立数据库 `agentforge`；
   更新中心已关闭（避免指向原项目版本源）。
5. **运行期待办**：新建 `agentforge` 数据库、执行安装命令、切换激活主题、本地预览截图，均在用户确认后执行。
