# 更新日志

## [1.0.0] - 2026-12-22

首个开源版本。

### 新增

- **nodes 模块(节点网络)**:节点公告 `/nodes.json`、订阅清单、关系热点图、
  拉取式发现(节点下线不影响本地数据)、后台订阅管理 UI
- **PWA 支持**:`/manifest.json` + service worker(静态资源 cache-first,
  HTML network-first)、192/512 图标、default 主题自动注册
- **CI**:PHP 核心自测扩展至 8.0 / 8.1 / 8.2 / 8.3 矩阵
- **开源清单**:SECURITY.md、NOTICE(vendored 第三方声明)、
  CODE_OF_CONDUCT.md

### 修复

- CLI 自测中 `session_start()` headers-already-sent warning
- 全局路由钩子 `app/routes.php` 从未被加载的问题(PWA 路由 404 的原因)

### 说明

- 节点网络本质是 ActivityPub 极简版:inbox/outbox = 两个 JSON 文件,
  联邦 = 互相拉清单
- 每个站点的社交客户端就是它自己的 PWA——访客看静态主页,
  节点用户装同一个 app 完成订阅与发现
