# AGENTS.md — AI 编程工具协作指引

> 本文件供 AI 编程工具(Cursor / Copilot / CodeArts 等)读取,用于在 P2Node 上安全地扩展功能。
> 人类贡献者请同时阅读 [CONTRIBUTING.md](CONTRIBUTING.md)。

## 项目定位

P2Node 是一个**零依赖的去中心化个人网站框架**:纯原生 PHP 8.0+ 做 HTTP,Node.js 做 WebSocket 信令,JSON 文件做存储,无 Composer、无数据库、无构建步骤。用户克隆后借助 AI 工具扩展自己的网站。

## 三层架构与改动边界(重要)

| 层 | 路径 | 能否改 | 说明 |
|----|------|--------|------|
| 框架核心 | `app/core/App.php` `www/` `app/templates/default/` `app/modules/_core/` `app/routes/` `start.*` | **尽量不要改** | 这是稳定内核,改了会影响所有用户。如必须改,先在 issue 讨论。 |
| 示例模块 | `app/modules/{blog,portfolio,gallery,...}/` | 可改可删 | 10 个示例模块是参考实现,用户按需保留/删除/修改。新增功能优先走"新建模块"。 |
| 用户数据 | `data/` | **绝不入库** | 运行时生成,已被 `.gitignore` 排除。永远不要把真实凭据写进任何会被提交的文件。 |

**新增功能的首选方式:在 `app/modules/` 下新建一个模块**,而不是修改核心或往已有模块塞代码。

## 模块约定

每个模块是一个目录,含 `module.json`(元数据)和 `routes.php`(路由),可选 `templates/`、`static/`、`lib/`。

### module.json 必填字段

```json
{
  "name": "example",          // 必须与目录名一致
  "title": "示例",
  "description": "一句话说明",
  "version": "1.0.0",
  "icon": "lucide-icon-name", // 用 lucide 图标名,不要用 emoji
  "lucide": "lucide-icon-name",
  "nav_order": 10,            // 导航排序,0 表示始终显示
  "core": false,              // true 表示核心模块(始终加载)
  "dependencies": [],         // 依赖的其他模块名
  "settings": {},             // 后台可配置项
  "content_type": {           // 声明后自动获得 /api/{name}/items CRUD
    "storage": "json",
    "file": "example/items",
    "fields": {}
  }
}
```

### routes.php 骨架

```php
<?php
// 模块路由。Router/Template/Storage/Auth/Api 等类已自动可用,无需 require。

Router::get('/example', function () {
    $items = Storage::json('example/items');      // 读 data/example/items.json
    Template::render('example/list', [            // 渲染 templates/list.php
        'title' => '示例',
        'items' => $items,
    ]);
});

Router::post('/example/create', function () {
    Auth::requireLogin();                          // 需要后台登录
    Session::validateCsrf();                       // 校验 CSRF
    // ... 业务逻辑
    Response::redirect('/example');
});
```

模块被 `ModuleManager` 自动发现,无需手动注册。非核心模块需在后台或 `data/config.json` 中启用。

## 核心类速查(都在 app/core/App.php)

| 类 | 常用方法 | 用途 |
|----|----------|------|
| `Router` | `get/post/put/delete/any/match/middleware/dispatch` | 路由注册,路径用正则(`(\d+)` 捕获参数) |
| `Template` | `render($tpl, $data)` `partial($name, $data)` `escape($s)` `markdown($s)` `csrfField()` | 模板渲染,模板查找顺序:模块→主题→全局 |
| `Config` | `get('a.b.c', $default)` `set('a.b', $val)` `save()` | 点号路径访问 `data/config.json` |
| `Storage` | `json('blog/posts')` 读 / `json('blog/posts', $data)` 写 `read/write/delete/list` | JSON 文件存储,原子写(tmp+rename),请求级内存缓存 |
| `Auth` | `check()` `requireLogin()` `login($pw)` `hashPassword($pw)` | 后台登录态,密码用 `password_hash` |
| `Api` | `requireAuth()` `json($d)` `error($msg)` `crud($module)` | REST API,Bearer Token + `hash_equals` |
| `Session` | `get/set/delete/flash/getFlash` `csrfToken()` `validateCsrf()` | Session + CSRF |
| `Request` | `input/post/get/file` `isPost()` `isAjax()` `validateUpload()` | 请求输入,自动解析 JSON body |
| `Response` | `json($d, $code)` `redirect($url)` `download($file)` | 响应输出 |
| `Logger` | `debug/info/warn/error($msg, $ctx)` | 日志,自动轮转(1MB/7天),级别可配 |
| `RateLimit` | `check($bucket, $ip, $max, $window)` | 限流,返回 false 表示超限 |
| `Database` | `conn/query/all/one/scalar/execute/insert/transaction` | 可选 SQLite(PDO),WAL 模式 |
| `ModuleManager` | `all/get/getEnabled/enable/disable` | 模块发现与加载,有文件级缓存 |

## 安全约定(必须遵守)

1. **任何写操作的后台路由**第一行 `Auth::requireLogin()`,第二行 `Session::validateCsrf()`。
2. **输出到 HTML 的用户内容**一律 `Template::escape($s)`(= `htmlspecialchars`)。
3. **公开 POST 端点**(如留言)必须 `RateLimit::check()` 限流,并加蜜罐字段防垃圾。
4. **密码**只用 `Auth::hashPassword()` / `password_verify()`,绝不明文存储或比较。
5. **文件上传**用 `Request::validateUpload()`,它做 MIME 检测;静态文件路由已禁止 PHP 执行。
6. **路径拼接**涉及用户输入时用 `basename()` 防遍历;`www/router.php` 已用 `realpath()` 校验。
7. **不要**把凭据写进 `config.example.json` 或任何非 `.gitignore` 排除的文件;凭据放 `data/` 下(已被排除)或环境变量。
8. **不要**用 emoji 做图标,用 lucide 图标名(`module.json` 的 `icon`/`lucide` 字段)。

## data/ 目录规则

- 所有用户数据在 `data/`,**已被 `.gitignore` 排除**,不入库。
- 框架只保留 `data/*.example.json` 作为示例模板,克隆者复制为同名 `.json` 后填自己的值。
- 写文件用 `Storage::json()` / `Storage::write()`,它们做原子写(tmp+rename),不要直接 `file_put_contents` 写 `data/`。
- 首次访问 `/install` 走安装向导,自动生成 `admin.password` 和 `api.token`。

## 新用户建站 playbook(agent 按此执行)

用户说"帮我用 P2Node 搭个网站"之类的话时,**走 CLI 直写配置,不要走 HTTP 安装向导**——agent 有 shell,几秒钟完成初始化:

1. **确认环境**:`php -v`(≥8.0)、`node -v`(≥18,仅信令服务需要)
2. **初始化配置**:复制 `data/config.example.json` → 写 `data/config.json`:
   - `site.name` / `site.description`:问用户(或用合理默认)
   - `admin.password`:问用户要一个 ≥8 位密码,**用 CLI 生成哈希**:
     ```php
     php -r "require 'app/core/App.php'; Config::load(); echo Auth::hashPassword('用户密码');"
     ```
     把输出(哈希)写进 config.json——**绝不明文存密码**
   - `admin.installed`:设 `true`(跳过 /install 向导——installed=false 时
     所有请求会被 302 到 /install,这是唯一必须走向导的情形)
   - `api.token`:`bin2hex(random_bytes(32))`
   - `modules`:按用户需求启用(默认全开示例模块即可)
   - **注意**:`messages` 模块**没有公开页面**——访客留言靠首页联系表单
     提交,后台 `/admin/messages` 查看,启用它不会产生 /messages 页面
   - **注意**:`ipv6-test` 模块建议启用(`"enabled": true`)——部署决策要用
3. **播种内容**(可选,推荐):两种存储形态——
   - JSON 数组类:`Storage::json('blog/posts', [...])`(博客/作品集/链接等)
   - Markdown 文件类:`Storage::write('pages/about.md', ...)`(关于页)
   - 用框架的 Storage 类写(原子写),不要裸 `file_put_contents`
4. **验证**:`php scripts/test_framework.php` 必须全过(有 8 个 HTTP 测试 skip 属预期——
   它们需要运行中的服务器,不影响结论)
5. **启动**:`php start.php`,确认 `http://localhost:8888` 正常渲染
6. **交付说明**:告诉用户两种部署模式(CF Tunnel 推荐 / IPv6 直连进阶),
   部署需要用户自己的域名和 DNS 权限——agent 做不了的部分明确说清楚。
   用户说"发布到公网"时,读 [DEPLOY.md](DEPLOY.md) 按清单执行:
   每步标了谁执行与验证方式,能验证的别留给用户猜。

**注意**:`data/` 下的文件永远不入库;写凭据只写 `data/config.json`(已 gitignore)。
agent 修改 `app/` 下代码后,跑 `php scripts/test_framework.php` 确认不破坏现有行为。

## 验证命令

```bash
# 框架自测(核心类 + 模块发现 + 模板 + CSRF + Logger,无需服务器运行)
php scripts/test_framework.php

# 启动服务器(默认 8888 端口)
php start.php

# 信令服务
cd server && node signal-server.js
```

修改核心类或模块后,先跑 `php scripts/test_framework.php` 确认不破坏现有行为。

## 常见任务

### 新增一个内容模块(最常见)
1. `app/modules/mything/` 新建目录
2. 写 `module.json`(含 `content_type` → 自动获得 CRUD API + 后台管理)
3. 写 `routes.php`(前台展示路由)
4. 写 `templates/list.php` `templates/view.php`
5. 后台启用模块,或让 AI 参照 `blog` 模块补后台管理 UI

### 新增一条 API
在模块 `routes.php` 里 `Router::get('/api/mything', fn)`,需要登录的加 `Api::requireAuth()`。

### 切换/新建主题
在 `app/themes/` 下建目录,含 `theme.json` + `templates/`(至少 `layout.php`)。模板查找会回退到 `default`,所以新主题只需覆盖想改的模板。