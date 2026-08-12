## 一句话结论

上传 GitHub 前做三件事：保留原项目 LICENSE、重写 README 说明二次创建关系、核对 .gitignore 排除运行产物。

## 清单

1. **LICENSE**：保留 GEOFlow 的 Apache-2.0 许可与版权声明。
2. **README**：写清定位、功能、快速开始与二次创建声明。
3. **.gitignore**：排除 vendor、node_modules、.env 与 docker-data 等运行产物。

## 额外建议

- 仓库简介用一句话讲清"是什么、为什么、怎么跑"。
- 附上前台截图与后台功能说明。
- 保留 PLAN.md 与审查日志作为工程过程记录（可选）。

## 提醒

不要把数据库文件、密钥与本地日志推上 GitHub；上传前自查一遍。
