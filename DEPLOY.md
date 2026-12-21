# 公网部署清单(agent 按此执行)

用户说"帮我发布到公网 / 怎么上线"时读此文档。
每步标注 **谁做**(agent / 用户 / 协作)与**验证方式**——agent 能验证的绝不留给用户猜。

## 先问清楚(agent 收集)

1. 有没有域名?在哪家注册商?(没有 → 先去买,这是硬门槛,agent 替代不了)
2. 有没有 Cloudflare 账号?(决定走模式 A)
3. 站点的实际用途?(纯展示 → 模式 A 足够;要 WebRTC 通话 → 模式 B 更完整)

## 模式决策

| 条件 | 模式 |
|------|------|
| 有域名 + 有 CF 账号(大多数) | **A: CF Tunnel** |
| 有域名 + 想要完整 P2P 通话 + 家里有 IPv6 | **B: IPv6 直连 + DDNS** |

模式 A:零入站端口、家宽 IP 不暴露、开箱即用。
模式 B:不经第三方、WebRTC 完整,但需要路由器配置。

---

## 模式 A:Cloudflare Tunnel(推荐)

### Step 1 域名接入 Cloudflare —— 用户

agent 说:"把域名加到 Cloudflare:登录 dash.cloudflare.com → Add site →
输入你的域名 → 选 Free 计划 → 按提示把注册商的 NS 记录改成 CF 分配的两个。
改完告诉我,我这边验证。"

**agent 验证**(NS 生效后):
```bash
nslookup -type=NS example.com    # 两个 NS 应指向 *.ns.cloudflare.com
```

### Step 2 安装 cloudflared —— agent

```bash
# Windows
winget install cloudflared        # 或下载到 bin/cloudflared.exe
# Linux
sudo apt install cloudflared
cloudflared --version              # 验证
```

### Step 3 创建隧道 —— agent(需用户在浏览器授权一次)

```bash
cloudflared tunnel login           # 打开浏览器选域名授权——告诉用户去点
cloudflared tunnel create p2node   # 记下输出的 Tunnel ID / token
```

### Step 4 DNS 路由 —— agent

```bash
cloudflared tunnel route dns p2node example.com
cloudflared tunnel route dns p2node www.example.com
```

**agent 验证**:
```bash
nslookup example.com               # 应解析到 *.cfargotunnel.com
```

### Step 5 配置 P2Node —— agent

把 token 写入 `.dev.vars`(仓库根目录,已被 .gitignore 排除):
```
CF_TUNNEL_TOKEN=<Step 3 的 token>
```
或写 `data/ddns_config.json` 的 `"cf_tunnel": true`。

### Step 6 启动 —— agent

```
start.bat          # Windows,自动检测 CF 模式
./start.sh         # Linux
```
看到日志 `CF Tunnel 模式启动` + 四服务(Cloudflared/Caddy/PHP/Node)即正常。

### Step 7 验证 —— agent

```bash
curl -sI https://example.com        # 期望 HTTP/2 200 + CF 边缘头
curl -s https://example.com | head  # 期望 HTML
```
然后打开 `https://example.com` 让用户确认。

---

## 模式 B:IPv6 直连 + DDNS(进阶)

### Step 1 检测 IPv6 —— agent

```bash
php scripts/debug_ipv6.php          # 看是否有全局 IPv6 + 能否直连
```
没有可用 IPv6 → 退回模式 A,明确告诉用户。

### Step 2 域名 + DDNS —— 协作

用户提供:阿里云 AccessKey(只写入 `data/ddns_config.json`,已 gitignore)。
agent 写配置:
```json
{
  "access_key_id": "...", "access_key_secret": "...",
  "domain": "example.com", "rr_list": ["@", "www"],
  "https_port": "8443", "cf_tunnel": false
}
```
agent 测试:`php scripts/ddns_aliyun.php`(期望解析更新成功)。
agent 安装定时任务:`scripts/install_ddns_task.bat`(Windows)。

### Step 3 防火墙放行 —— 用户(管理员)

agent 说:"以管理员身份运行 `scripts/firewall_rules.ps1`(Windows)
或 `sudo bash scripts/firewall_rules.sh`(Linux),放行 8888/8090/443。"

### Step 4 HTTPS(Caddy)—— agent

```bash
php scripts/generate_caddyfile.php    # 生成 Caddyfile(自动)
# 启动器会自动以 HTTPS 模式拉起 Caddy
```

### Step 5 验证 —— agent

```bash
curl -sI https://example.com          # Let's Encrypt 证书生效后 200
```
首次证书申请需 443 可达 + 域名 NS 已指向——若失败,按 README 的 HTTPS 故障排查章节处理。

---

## 交付话术(agent 收尾时对用户说)

"站点已上线 https://example.com。三件事记住:
1. **随时能关机**——电脑关了站点就下线,这是所有权的一部分,不是故障
2. **安全巡检**——后台 /admin/security 页定期看一眼;想跑系统级巡检,Windows 跑 `scripts/inspect.ps1`
3. **数据全在 `data/`**——想迁移整个站点,拷这个目录就行"

## 常见故障速查

| 症状 | 处理 |
|------|------|
| NS 未生效 | 等几分钟,`nslookup -type=NS` 重试 |
| CF 隧道连不上 | `cloudflared tunnel list` 看状态;token 过期则重建 |
| 证书申请失败 | 443 未放行 / NS 未指向,先查这两项 |
| DDNS 不更新 | AccessKey 权限(需 DNS 修改权)/ 定时任务是否安装 |
| 手机通话不可用 | 模式 A 下 WebRTC 媒体直连受限,见 README 部署模式章节说明 |
