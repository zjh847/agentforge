## 一句话结论

一条命令拉起 PostgreSQL、Redis 与全部应用服务，初始化容器自动完成迁移与演示内容安装。

## 快速开始

1. 复制环境变量：`cp .env.example .env`，按需修改数据库与站点名。
2. 构建镜像：`docker compose build`。
3. 启动服务：`docker compose up -d`。
4. 访问前台与后台，用初始化管理员账号登录。

## 服务说明

- `init`：一次性执行迁移与安装，完成后自动退出。
- `app`：应用服务，映射 `APP_PORT` 指定的宿主机端口。
- `queue`：文章生成与分发队列。
- `scheduler`：调度器与 `reverb`：实时能力。

## 常见问题

- 端口冲突：修改 `APP_PORT` 与 `REVERB_EXPOSE_PORT`。
- 首次安装无内容：确认执行了 `php artisan geoflow:install`。
- 生产环境：使用 Nginx + PHP-FPM 的部署配置。
