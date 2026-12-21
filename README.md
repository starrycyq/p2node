<!-- P2Node: 零依赖的个人网站框架 | MIT License -->
# P2Node - 去中心化个人服务器框架

> AI 时代的去中心化个人网站框架 · 让每台电脑都能成为服务器

## 为什么做这个

中国 IPv6 已经相当普及,购买一个简单域名 + DDNS 脚本就能解决 IPv6 地址变化的问题。这意味着:

- **每个人、每个公司都可以用自己的电脑当服务器**
- 不需要购买云服务器
- 不需要备案(目前 IPv6 直连尚不强制要求)
- 数据完全在本地,真正属于自己

AI 时代为每个人提高了创造力,**去中心化的个人网站形态可能才是正解**——否则很难找到普通人用 AI 的必要性。各行各业都能借助 AI 编程工具 + 这个框架,快速搭建自己的网站。

## 正确的使用流程

```
1. 用户借助 AI 编程工具,克隆本项目
2. 在 AI 帮助下完成 IPv6 放行、地址读取
3. 购买一个域名
4. 配置 DDNS 脚本(本项目已内置阿里云 DDNS)
5. 启动服务器: php start.php
6. 浏览器访问自己的域名,看到网站已上线
7. 选择主题(项目内含两套示例主题:default / qingcheng)
8. 让 AI 根据自己的需求完成网站建设
9. 初步建设完成后,在后台日常上传/修改内容
```

## 特点

- 🚀 **零依赖启动** - 纯原生 PHP + Node.js(信令服务),无 Composer,无数据库,双击 `start.bat` 即可运行
- 🌐 **双模式部署** - CF Tunnel(推荐,零入站端口)或 IPv6 直连 + DDNS(进阶,完整 P2P),数据都在本地
- 🔐 **自动 HTTPS** - CF 边缘 TLS 或 Caddy Let's Encrypt,WebRTC/摄像头/麦克风无障碍
- 🌍 **CF Tunnel** - 支持 Cloudflare Tunnel,无需公网 IP、无需开放入站端口,TLS 由 CF 边缘处理
- 📦 **便携式** - 解压即用,可放在 U 盘里随身携带
- 🎨 **主题系统** - 支持主题切换,内置 `default` 和 `qingcheng` 两套示例
- 🔌 **模块化** - 可扩展的插件架构,按需启用/禁用,10 个示例模块供 AI 参考
- 📞 **P2P 通讯** - Node.js WebSocket 信令 + WebRTC,基于 IPv6 实现访客与站主直连通话(未来可扩展直播)
- 🔒 **安全** - CSRF 保护、密码哈希、路径遍历防护、API Token 认证、内置安全巡检
- 🕸️ **节点网络** - 每个站点即一个节点:公开 `/nodes.json` 公告,拉取式发现其他站点,订阅清单 + 关系热点图,节点随时可关机
- 📱 **PWA** - 站点可"添加到主屏幕",成为手机上的 app;静态资源离线可开,数据仍在自己机器上
- 👤 **AI 友好** - 代码结构清晰,模块约定明确,便于 AI 编程工具理解和扩展

## 快速开始

### Windows
```
双击 start.bat
```
`start.bat` 会同时启动两个服务:
- PHP HTTP 服务(端口 8888)— 所有页面、后台、留言 API
- Node.js WebSocket 信令服务(端口 8090)— 通话信令、通话记录

### Linux / Mac
```bash
chmod +x start.sh
./start.sh
# 或者分别启动:
php start.php 8888 &
cd server && node signal-server.js &
```

### 自定义端口
```bash
php start.php 9000   # 默认 8888
```

### 访问地址
- 本地: http://localhost:8888
- 局域网: http://你的IP:8888
- IPv6: http://[你的IPv6]:8888
- 后台: http://localhost:8888/admin

首次访问会进入安装向导,设置站点名称和管理员密码。

## 用 AI agent 建站(推荐方式)

P2Node 的设计初衷:克隆后让 AI 编程工具(Cursor / Claude Code / CodeArts 等)帮你建站。
**你不需要懂 PHP,只需要一句话:**

```
克隆 https://github.com/starrycyq/p2node,按照 AGENTS.md 的建站流程,
帮我搭好我的个人网站:站点名"我的小站",启用博客/作品集/相册/链接/关于/留言模块,
主题用 default,写一篇欢迎博客和关于页,然后告诉我怎么发布到公网。
```

agent 会:检查环境 → 写 `data/config.json` 初始化(密码哈希存储)→
播种内容 → 跑自测 → 启动服务器 → 告诉你部署选项。整个过程几分钟。

**手动建站**也完全可以:双击 `start.bat`,浏览器走安装向导即可。

## 部署模式:两种,按需选择

P2Node 支持两种部署模式,**数据都完全在你自己机器上**,区别只在入口:

| | **模式 A:CF Tunnel(推荐)** | **模式 B:IPv6 直连 + DDNS(进阶)** |
|---|---|---|
| 入口 | Cloudflare 边缘 → 出站隧道 → 本地 | 域名 → DDNS → 你的 IPv6 直连 |
| 公网暴露 | 零入站端口,家宽 IP 不暴露 | 直接暴露家宽 IPv6 |
| 网络要求 | 任意网络(CGNAT/校园网/4G 都行) | 需要可用 IPv6 + 路由器放行端口 |
| HTTPS | CF 边缘自动 TLS | Caddy 自动申请 Let's Encrypt |
| WebRTC 通话 | 信令通;媒体直连受网络环境影响 | 完整 P2P 直连 |
| 适合 | 大多数人,开箱即用 | 追求极致掌控/玩 homelab 的人群 |

**怎么选:**

- **绝大多数人 → 模式 A**。没有公网 IP 也能用,家宽 IP 不暴露给扫描器,
  安全面最小,`start.bat` 双击即用。详见 [Cloudflare Tunnel 配置](#cloudflare-tunnel-配置推荐无需公网-ip)
- **有 IPv6 且愿意折腾 → 模式 B**。机器和数据完全不经第三方,WebRTC
  P2P 通话完整可用。详见 [DDNS 配置](#ddns-配置)与 [HTTPS 配置](#https-配置推荐)

两种模式的逐步执行清单(含谁做、每步验证方式)见
[DEPLOY.md](DEPLOY.md)——用户让 agent"发布到公网"时,agent 按此清单逐项打勾执行。

两种模式可以随时切换,数据不迁移——`data/` 下的东西一模一样。
"随时能关机"的承诺在两种模式下都成立:**模式 A 下你的家宽 IP 根本不出现在公网上,
模式 B 下 IP 是你的,但访问全凭你开不开机。**

> **通话功能说明:** WebRTC 媒体流需要两端直连。模式 B 下是完整 P2P;
> 模式 A 下信令一定通,媒体直连取决于两端网络(直连失败时通话不可用,
> 这是 P2P 的物理限制,不是框架缺陷)。

## 项目架构

P2Node 分为三层,开源时全部对外公开:

### 第一层:框架核心

框架本身的核心代码,稳定可靠,不应轻易修改:

| 路径 | 说明 |
|------|------|
| `app/core/App.php` | 框架内核(Router / Template / Config / Auth / Storage / ModuleManager / Api / Database / Request / Response) |
| `www/index.php` `www/router.php` | Web 入口 + 静态文件路由 |
| `app/templates/default/` | 全局模板(layout / 404 / install) |
| `app/themes/default/` | 默认主题 |
| `app/themes/qingcheng/` | 第二套示例主题(东方人文编辑风) |
| `app/modules/_core/` | 核心模块(home / admin / contact) |
| `app/routes.php` | 全局路由(作品集入口等) |
| `app/routes/api.php` | REST API 路由 |
| `start.php` `start.bat` `start.sh` | 启动脚本 |
| `scripts/` | DDNS / 防火墙 / IPv6 调试脚本 |

### 第二层:示例模块

10 个示例模块,作为 AI 的参考实现,新用户克隆后可按需保留或删除:

| 模块 | 路径 | 功能 |
|------|------|------|
| 博客 | `/blog` | 文章发布管理,支持系列分类 |
| 作品集 | `/portfolio` | 项目/作品展示 |
| 相册 | `/gallery` | 图片相册管理 |
| 链接 | `/links` | 书签/友情链接 |
| 关于 | `/about` | 个人介绍页面(含简历数据) |
| 文件 | `/files` | 文件分享下载 |
| 留言 | 无公开页 | 访客通过首页联系表单提交,后台 `/admin/messages` 查看/回复(不是独立页面) |
| 创作 | `/creation` | MV/影像作品,slug 路由 + HTTP Range 流式播放 |
| 学习 | `/reading` | 经典文集在线阅读,自包含阅读站 |
| 动态聚合 | `/feeds` | **基础能力**:配置驱动的外部数据源聚合 |

> **注:** `feeds` 是通用基础能力——想聚合热榜就配热榜 API,想展示 API 目录就配目录接口,
> 内容形态由用户配置决定,不在框架里写死。
> 站点网络(`nodes`)见[节点网络](#节点网络每个站点都是一个节点)。

### 第三层:用户内容

`data/` 目录下的所有内容,运行时自动创建,**不随框架开源**:

```
data/
├── config.json            站点配置(含密码哈希,安装后生成)
├── ddns_config.json       DDNS 配置(含阿里云 Key,需自行创建)
├── blog/posts.json        博客文章
├── messages/items.json    留言数据
├── pages/about.md         关于页面 Markdown
├── uploads/               上传的文件
└── cache/                 运行时缓存
```

## 核心模块详解

### home - 首页模块
个人主页展示,模板在 `app/modules/_core/home/templates/home.php`。

### admin - 后台管理
访问 `/admin` 进入后台管理:
- 仪表盘 - 站点概览、系统信息
- 站点设置 - 名称、描述、密码
- 模块管理 - 启用/禁用模块
- 内容管理 - 博客 / 作品集 / 链接 / 相册 / 文件
- 页面管理 - 编辑关于等自定义页面
- 留言管理 - 查看访客留言

### contact - 联系模块(留言 API)
- 访客留言: `POST /api/messages` 提交留言
- 后台查看: `/admin/messages`

### realtime - 实时通信模块(WebSocket 信令)
基于 Node.js WebSocket 实现 WebRTC 通话信令,解决 PHP 内置服务器单进程阻塞问题:
- 信令服务: `server/signal-server.js`(端口 8090,Node.js + ws 库)
- 浏览器客户端: `app/modules/_core/realtime/static/signal.js`
- 通话记录: `data/call_logs.json`(Node.js 写入,PHP 后台读取)
- 通话记录后台: `/admin/call-logs`
- TURN 中继:内置 OpenRelay 免费 TURN 服务器,IPv4 访客/对称 NAT 穿透
- 音频处理:回声消除 + 噪声抑制 + 自动增益(消除杂音/回声)
- WebSocket 心跳:30 秒 ping/pong 保活,适配 CF Tunnel 100 秒超时

**通话流程:** 访客点击通话 → WebSocket 发 call_request → 站主后台收到来电通知 → 接听 → WebRTC offer/answer 交换 → P2P 直连通话 → 任一方挂断 → 对方收到 call_ended → 通话记录写入。

**为什么用 Node.js:** PHP 内置服务器是单进程,WebSocket 长连接会阻塞所有 HTTP 请求。Node.js 单独进程跑 WebSocket,PHP 专注 HTTP,职责清晰,无阻塞。

**未来扩展:** 基于同一 Node.js 服务可扩展直播、屏幕共享、多人会议等功能。

## DDNS 配置

项目内置阿里云 DDNS 脚本,自动同步 IPv6 地址到域名解析:

### 1. 获取阿里云 AccessKey
访问 https://ram.console.aliyun.com/manage/ak 创建 AccessKey。

### 2. 配置凭证(二选一)

**方式 A:配置文件(推荐,方便定时任务读取)**

创建 `data/ddns_config.json`:

```json
{
  "access_key_id": "LTAI...",
  "access_key_secret": "...",
  "domain": "example.com",
  "rr_list": ["@", "www"],
  "https_port": "8443",
  "cf_tunnel": false
}
```

字段说明:
- `access_key_id` / `access_key_secret`:阿里云 AccessKey(也可用环境变量 `ALICLOUD_ACCESS_KEY_ID` / `ALICLOUD_ACCESS_KEY_SECRET`)
- `domain`:主域名
- `rr_list`:要更新的子域名记录列表(`@` 表示主域名)
- `https_port`:HTTPS 端口(默认 443,非标端口如 8443 需指定)
- `cf_tunnel`:是否使用 Cloudflare Tunnel 模式(默认 false,见下方 CF Tunnel 章节)

**方式 B:环境变量(更安全,适合 CI/CD)**

```bash
export ALIYUN_ACCESS_KEY_ID=LTAI...
export ALIYUN_ACCESS_KEY_SECRET=...
export DDNS_DOMAIN=example.com
export DDNS_RR_LIST="@,www"   # 可选,默认 "@,www"
```

### 3. 测试运行
```bash
php scripts/ddns_aliyun.php
```

### 4. 安装定时任务(每 5 分钟自动更新)
```bash
scripts\install_ddns_task.bat   # Windows
```

### 防火墙放行
以管理员身份运行:
```powershell
powershell -ExecutionPolicy Bypass -File scripts\firewall_rules.ps1
```

Linux:
```bash
sudo bash scripts/firewall_rules.sh
```

放行端口: `8888`(Web) / `8090`(备用信令) / `9000`(备用) / `443`(HTTPS,启用 Caddy 后必需)。

**IPv6 直连提示:** 若要通过 IPv6 远程访问,还需在路由器/光猫放行这些端口。

## HTTPS 配置(推荐)

现代浏览器的 WebRTC、摄像头、麦克风、地理定位、Service Worker 等能力都要求 **安全上下文**(HTTPS 或 localhost)。要让手机端通话可用,必须启用 HTTPS。

P2Node 采用 **Caddy 反向代理** 方案,自动申请并续期 Let's Encrypt 证书,零配置、单文件、跨平台。

### 工作原理

```
浏览器 ──HTTPS/WSS──> Caddy(:443) ──HTTP──>  PHP(:8888)
                                     └──WS──>  Node.js(:8090, /ws 路径)
```

- Caddy 监听 443,自动申请 Let's Encrypt 证书(有效期 90 天,自动续期)
- HTTP 请求反代到 PHP(localhost:8888)
- WebSocket 请求(/ws 路径)反代到 Node.js(localhost:8090)
- HTTP 自动 308 跳转到 HTTPS

### 1. 下载 Caddy

访问 https://caddyserver.com/download ,选择 **Windows 64-bit**(或对应平台),下载 zip 解压后得到单文件 `caddy.exe`(约 15MB)。

放到项目目录:

```
P2Node/
└── bin/
    └── caddy.exe   ← 放这里
```

> Linux/Mac: 把 `caddy` 二进制放到 `bin/caddy` 并 `chmod +x`。也可放到系统 PATH 中。

### 2. 启用 HTTPS 模式

确保 `data/ddns_config.json` 已配置域名(见上一节 DDNS 配置),然后正常启动:

```
双击 start.bat   # 或 ./start.sh
```

`start.bat` 会自动检测:
- 若 `CF_TUNNEL_TOKEN` 环境变量存在 **或** `ddns_config.json` 中 `cf_tunnel: true` → **CF Tunnel 模式**:启动 cloudflared + Caddy(HTTP) + PHP + Node.js
- 若 `bin/caddy.exe` 存在 **且** `data/ddns_config.json` 存在 → **HTTPS 模式**:启动 Caddy(前台) + PHP + Node.js 三服务
- 否则 → **HTTP 模式**:启动 PHP + Node.js 两服务(向后兼容)

启动后控制台会显示:

```
Caddy:          bin\caddy.exe
HTTPS:          ENABLED (Let's Encrypt auto-cert)
Three services: Caddy(443) + PHP(8888) + Node(8090)
```

### 3. 首次启动注意事项

- Caddy 首次启动会向 Let's Encrypt 申请证书,**约 10-30 秒**
- 证书存储在 `data/caddy/` 目录(已被 .gitignore 排除)
- 申请证书前请确认:
  1. 域名 AAAA 记录已正确指向本机 IPv6(运行 `php scripts/ddns_aliyun.php` 立即更新)
  2. 路由器/光猫已放行 443 端口
  3. Windows 防火墙已放行 443 端口(运行 `scripts\firewall_rules.ps1`)
  4. 80 端口可达(Let's Encrypt 用 HTTP-01 验证,Caddy 会自动处理)

### 4. 验证 HTTPS 生效

浏览器访问 `https://你的域名`,地址栏应显示锁形图标。控制台 F12 输入:

```javascript
window.isSecureContext   // 应为 true
```

此时手机端的通话、视频功能即可正常使用。

### 5. 证书续期

Caddy 会在证书到期前 30 天自动续期,**无需任何人工干预**。续期期间服务不中断。

### 6. 故障排查

| 问题 | 原因 | 解决 |
|------|------|------|
| 证书申请失败,日志显示 `connection refused` | 80/443 端口未放行 | 检查防火墙 + 路由器 |
| 证书申请失败,日志显示 `unauthorized` | 域名未指向本机 | 运行 `php scripts/ddns_aliyun.php` |
| 浏览器访问超时 | IPv6 不通 | 测试 `curl -v https://你的域名` |
| WebSocket 连接失败(wss://) | Caddyfile 未生成或 /ws 反代规则丢失 | 删除 `Caddyfile`,重新启动 |
| HTTPS 模式未启用 | Caddy 未找到 | 确认 `bin/caddy.exe` 存在 |
| HTTPS 模式未启用 | ddns_config.json 不存在 | 先配置 DDNS |

### 7. 自定义 Caddyfile

`Caddyfile` 由 `scripts/generate_caddyfile.php` 自动生成,**请勿手动修改**(每次启动会覆盖)。

如需自定义(如配置邮箱接收证书到期提醒),编辑 `scripts/generate_caddyfile.php` 中的模板,或修改 `data/ddns_config.json` 后重启。

### 8. 关闭 HTTPS

删除 `bin/caddy.exe` 或 `data/ddns_config.json`,重启即可回到 HTTP 模式。已申请的证书保留在 `data/caddy/` 中,下次启用时自动复用。

## Cloudflare Tunnel 配置(推荐:无需公网 IP)

Cloudflare Tunnel(cloudflared)通过出站隧道连接 CF 边缘网络,无需公网 IP、无需开放入站端口、TLS 由 CF 边缘处理。适合:
- 没有公网 IPv4/IPv6 的环境(如 NAT 后的家庭网络)
- 不想在防火墙开放 443 端口
- 想利用 CF 的 CDN 缓存、DDoS 防护

### 工作原理

```
浏览器 ──HTTPS/WSS──> Cloudflare 边缘 ──隧道──> cloudflared ──HTTP──> Caddy(:8443) ──HTTP──> PHP(:8888)
                                                                                    └──WS──> Node.js(:8090)
```

- cloudflared 通过出站连接建立隧道,无需任何入站端口
- CF 边缘处理 TLS 终止,本地 Caddy 只跑 HTTP(`:8443`)
- Caddy 仍负责 `/ws` 路径反代到 Node.js

### 1. 安装 cloudflared

**Windows:**
```powershell
winget install cloudflare.cloudflared
```
或从 https://github.com/cloudflare/cloudflared/releases 下载 `cloudflared.exe` 放到 `bin/cloudflared.exe`。

**Linux:**
```bash
sudo apt install cloudflared
```

### 2. 创建隧道

```bash
cloudflared tunnel login          # 浏览器授权
cloudflared tunnel create p2node  # 创建隧道,记下 Tunnel ID
```

### 3. 配置 DNS

将域名 CNAME 指向隧道:
```bash
cloudflared tunnel route dns p2node example.com
cloudflared tunnel route dns p2node www.example.com
```

或手动在 CF DNS 面板添加 CNAME 记录:`example.com → <tunnel-id>.cfargotunnel.com`

### 4. 生成隧道 Token

```bash
cloudflared tunnel token p2node
```

或到 CF Zero Trust 面板 → Networks → Tunnels → 选择隧道 → Install → 复制 Token。

### 5. 配置 P2Node

**方式 A:环境变量(推荐)**

设置 `CF_TUNNEL_TOKEN` 环境变量(或写入 `.dev.vars`):
```
CF_TUNNEL_TOKEN=eyJh...你的隧道token...
```

**方式 B:配置文件**

在 `data/ddns_config.json` 中添加:
```json
{
  "cf_tunnel": true
}
```
并设置 `CF_TUNNEL_TOKEN` 环境变量。

### 6. 启动

```
双击 start.bat   # 或 ./start.sh
```

`start.bat` 检测到 `CF_TUNNEL_TOKEN` 或 `cf_tunnel: true` → CF Tunnel 模式,启动 cloudflared + Caddy(HTTP) + PHP + Node.js 四服务。

### 7. CF Tunnel vs HTTPS 直连对比

| 特性 | CF Tunnel | HTTPS 直连(Caddy) |
|------|-----------|-------------------|
| 公网 IP | 不需要 | 需要(IPv4 或 IPv6) |
| 入站端口 | 不需要 | 需开放 443 |
| TLS 证书 | CF 边缘处理 | Caddy 自动申请 Let's Encrypt |
| CDN 缓存 | 有(CF 全球边缘) | 无 |
| DDoS 防护 | 有(CF) | 无 |
| 延迟 | 取决于 CF 边缘节点 | 直连,通常更低 |
| WebSocket | 支持(100 秒空闲超时) | 支持(无超时) |
| 配置复杂度 | 中等(需 CF 账号) | 低(自动) |

> **注意:** CF 免费版 WebSocket 有 100 秒空闲超时,P2Node 已内置 30 秒心跳保活,无需额外处理。

## API

启动后可通过 API Token 认证访问 REST API:

```bash
# 获取站点信息
curl -H "Authorization: Bearer YOUR_TOKEN" http://localhost:8888/api

# 获取文章列表
curl -H "Authorization: Bearer YOUR_TOKEN" http://localhost:8888/api/blog/items

# 获取统计信息
curl -H "Authorization: Bearer YOUR_TOKEN" http://localhost:8888/api/stats
```

API Token 在安装时自动生成,可在 `data/config.json` 中查看。

## 主题系统

项目内置两套主题,均随框架开源:

### default - 默认主题
- 路径: `app/themes/default/`
- 风格: 现代渐变 + 玻璃拟态
- 资源: Tailwind CSS JIT(浏览器端编译)

### qingcheng - 东方人文编辑风主题
- 路径: `app/themes/qingcheng/`
- 风格: 宣纸米白 + 浓墨 + 朱砂红,思源宋体
- 详见 [app/themes/qingcheng/README.md](app/themes/qingcheng/README.md)

### 切换主题
编辑 `data/config.json`,把 `theme` 字段改为 `"default"` 或 `"qingcheng"`。

### 自定义主题
在 `app/themes/` 下创建新主题文件夹,参考 `default` 或 `qingcheng` 主题结构。

## 目录结构

```
P2Node/
├── start.bat                  # Windows 启动脚本
├── start.sh                   # Linux/Mac 启动脚本
├── start.php                  # 启动入口(默认端口 8888)
├── README.md                  # 本文档
│
├── www/                       # Web 入口
│   ├── index.php              # Web 入口
│   └── router.php             # 静态文件路由 + ETag + gzip
│
├── app/
│   ├── core/
│   │   └── App.php            # 框架核心(10 个类)
│   ├── routes.php             # 全局路由(作品集入口)
│   ├── routes/
│   │   └── api.php            # REST API 路由
│   ├── templates/
│   │   └── default/           # 全局模板(layout / 404 / install)
│   ├── themes/
│   │   ├── default/           # 默认主题
│   │   └── qingcheng/         # P2Node主题(东方人文风)
│   ├── modules/
│   │   ├── _core/             # 核心模块
│   │   │   ├── home/          # 首页
│   │   │   ├── admin/         # 后台管理
│   │   │   └── contact/       # 联系模块(SSE + WebRTC + 留言)
│   │   ├── blog/              # 示例模块: 博客
│   │   ├── portfolio/         # 示例模块: 作品集
│   │   ├── gallery/           # 示例模块: 相册
│   │   ├── links/             # 示例模块: 链接
│   │   ├── about/             # 示例模块: 关于(含简历数据)
│   │   ├── files/             # 示例模块: 文件分享
│   │   ├── creation/          # 示例模块: 创作(MV/影像)
│   │   ├── reading/           # 示例模块: 学习(文集阅读)
│   │   ├── feeds/             # 基础能力: 外部源聚合
│   │   ├── nodes/             # 基础能力: 节点网络
│   │   └── messages/          # 示例模块: 留言查看
│   └── static/                # 通用前端资源(alpine / aos / icons)
│
├── data/                      # 用户数据(运行时自动创建,不开源)
│   ├── config.json
│   ├── ddns_config.json
│   ├── blog/ messages/ pages/ uploads/ cache/
│
└── scripts/                   # 辅助脚本
    ├── ddns_aliyun.php        # 阿里云 DDNS 主脚本
    ├── ddns_run.bat           # 手动运行 DDNS
    ├── install_ddns_task.bat  # 安装定时任务
    ├── uninstall_ddns_task.bat# 卸载定时任务
    ├── firewall_rules.ps1     # Windows 防火墙
    ├── firewall_rules.sh      # Linux 防火墙
    └── debug_ipv6.php         # IPv6 调试工具
```

## 技术栈

- PHP 7.4+(推荐 8.0+)
- 无数据库(JSON 文件存储)
- 纯原生 PHP(零框架依赖,零 Composer 依赖)
- Tailwind CSS(浏览器端 JIT)
- Alpine.js(浏览器端)
- WebRTC + WebSocket(P2P 通讯,含 TURN 中继)
- 阿里云 SDK(DDNS,纯原生 HTTP 签名实现,无 SDK 依赖)
- Cloudflare Tunnel(可选,无需公网 IP 的隧道部署)

## 安全特性

- 密码使用 `password_hash()` 哈希存储
- 所有表单包含 CSRF Token 验证
- API 使用 Bearer Token 认证(`hash_equals` 时序安全比较)
- 文件上传 MIME 类型检测 + 扩展名白名单
- 路径遍历防护(`realpath()` + `basename()`)
- 删除操作使用 POST 方法 + CSRF 验证
- Session Cookie 设置 HttpOnly + SameSite=Lax
- 输出统一使用 `htmlspecialchars` 转义
- 登录失败计数 + 原子写入(防爆破)
- 留言 API 按 IP 限流(`RateLimit`,60 秒 5 条,防留言轰炸)
- 可选安全响应头(后台"安全巡检"一键开启:X-Frame-Options / nosniff / Referrer-Policy / Permissions-Policy / HSTS)
- 内置**安全巡检模块**(后台 → 安全巡检):只读检查端口开放、防火墙状态、DDNS 域名漂移、外联连接、硬编码凭据、上传目录危险文件、登录爆破迹象、HTTPS 配置、敏感文件权限;并提供一键加固动作(开启/关闭安全头、轮换 API Token、补全 .gitignore)

## 开发

### 环境要求
- PHP 7.4 或更高版本
- 无需 Composer
- 无需数据库
- 推荐 OPcache(已通过 `start.php` 自动启用)

### 添加模块
1. 在 `app/modules/` 下创建模块目录
2. 创建 `module.json` 定义模块元数据(`name` / `title` / `description` / `nav_order` 等)
3. 创建 `routes.php` 注册路由(使用 `Router::get/post/any`)
4. 创建 `templates/` 目录存放模板
5. 模块自动被发现并注册,可在后台模块管理中启用/禁用

### 模板渲染
```php
Template::render('template-name', [
    'title' => '页面标题',
    'data' => $data,
]);
```

### 存储操作
```php
// JSON 存储
$posts = Storage::json('blog/posts');              // 读取 data/blog/posts.json
Storage::json('blog/posts', $posts);                // 写入
$files = Storage::list('uploads');                  // 列目录
```

### API 开发
```php
Router::any('/api/items', function() {
    Api::requireAuth();   // 要求 Token 认证
    Api::crud('blog');    // 自动 CRUD
});
```

## 节点网络:每个站点都是一个节点

启用 `nodes` 模块后,你的站点成为 P2Node 网络中的一个节点:

- **节点公告**:后台「节点公告」页填写名称/地址/介绍,站点公开 `/nodes.json`(可一键关闭公开)
- **发现与订阅**:在 `/network` 页手动添加你关注的节点;你的服务器会拉取它们的 `/nodes.json`,聚合成本地快照
- **关系热点图**:我的节点居中,订阅节点环绕,在线/离线一目了然
- **拉取式,零推送依赖**:我关注 A,A 下线了——我的数据不受影响,只显示"已下线";我下线了,B 上线时照常拉我的清单。**任何一方都不需要在线才能完成社交**

节点网络是 ActivityPub 的极简版:inbox/outbox 简化成两个 JSON 文件,联邦逻辑简化成"互相拉清单"。每个站点的社交客户端就是它自己的 PWA——访客看到静态主页,节点用户装同一个 app 完成订阅与发现。

## 掌控感 = 责任也在你手上

这个框架把公网暴露的能力交到你手上。家用宽带 + IPv6 直连意味着出问题时 ISP 和责任方都指向你。请:

- 使用强密码(安装向导强制 ≥8 位),不要沿用默认配置
- 只启用需要的模块——每个模块都是一个攻击面
- 定期查看后台「安全巡检」页(13 项只读检查:端口暴露、爆破迹象、凭据泄露等)
- 敏感数据不要放进会被提交的文件;`data/` 已在 `.gitignore` 排除

这不是吓唬人,是自建服务器的诚实契约:**"随时能关机"的另一面是"随时能关机检查自己"**。详见 [SECURITY.md](SECURITY.md)。

## 开源许可

MIT License

---

**P2Node** - 让每个人都能拥有自己的服务器,AI 时代的去中心化个人网站框架
