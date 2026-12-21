# 贡献指南

感谢你为 P2Node 贡献代码!P2Node 是一个零依赖的去中心化个人网站框架,目标是让普通人借助 AI 工具就能搭建自己的网站。

## 开发环境

- PHP 8.0+(无需 Composer)
- Node.js 18+(用于信令服务,仅依赖 `ws`)
- 推荐开启 OPcache(`start.php` 会自动尝试加载)

```bash
# 启动开发服务器
php start.php              # HTTP 服务(默认 8888)
cd server && node signal-server.js   # 信令服务(8090)

# 跑自测
php scripts/test_framework.php
```

首次访问 `http://localhost:8888` 会进入安装向导,设置管理员密码。

## 项目结构(三层)

1. **框架核心**(`app/core/App.php`、`www/`、`app/modules/_core/`、`app/templates/default/`):稳定内核,**修改需谨慎**,建议先开 issue 讨论。
2. **示例模块**(`app/modules/blog/` 等 13 个):参考实现,可自由修改/删除/新增。
3. **用户数据**(`data/`):运行时生成,**不入库**(已在 `.gitignore` 排除)。

新增功能优先走"新建模块"(`app/modules/{name}/`),而不是改核心。详见 [AGENTS.md](AGENTS.md)。

## 代码风格

- PHP 8.0+ 语法可用(`str_starts_with`、箭头函数、命名参数、match 等)。
- 缩进 4 空格;字符串优先单引号。
- **不写注释**除非逻辑确实晦涩;类名/方法名/变量名要自解释。
- 图标用 [lucide](https://lucide.dev) 图标名,**不用 emoji**。
- 用户输入输出到 HTML 一律 `Template::escape()`。

## 安全要求(硬性)

- 后台写路由:`Auth::requireLogin()` + `Session::validateCsrf()`。
- 公开 POST 端点:`RateLimit::check()` 限流。
- 密码:`Auth::hashPassword()` / `password_verify()`,禁止明文。
- 文件上传:`Request::validateUpload()`(做 MIME 检测)。
- **绝不**把真实凭据(密钥、token、密码哈希)提交进仓库。凭据放 `data/` 下(已 gitignore)或环境变量。`*.example.json` 里只留空占位符。
- 路径拼接用户输入时用 `basename()` 防遍历。

## 提交规范

- 标题用中文或英文均可,祈使句,不超过 50 字。
- 一个 PR 只做一件事;大改动拆成多个 PR。
- 修改核心类或模块后,确保 `php scripts/test_framework.php` 通过。
- 不要在 PR 里提交 `data/config.json`、`data/ddns_config.json`、`Caddyfile`、`*.log`、`node_modules/` 等运行时文件。

## 测试

目前测试在 `scripts/test_framework.php`(核心类 + 模块发现 + 模板 + CSRF + Logger)和 `server/test-signal.js`(信令)。新增核心逻辑请补对应测试。

```bash
php scripts/test_framework.php          # 应全部 pass
node server/test-signal.js              # 信令自测
```

## 报告安全漏洞

请**不要**在公开 issue 里报告安全漏洞。私下联系维护者,我们会在修复后致谢。

## 许可

贡献的代码按 [MIT License](LICENSE) 发布。