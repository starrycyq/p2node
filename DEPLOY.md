# 公网部署清单(agent 按此执行)

用户说"帮我发布到公网 / 怎么上线"时读此文档。
每步标注 **谁做**(agent / 用户 / 协作)与**验证方式**——agent 能验证的绝不留给用户猜。

## 术语表(跟用户说话时直接复制,不要自己翻译)

用户是普通人,以下解释已写好通俗版本——**照抄,别改写**,改写会引入歧义:

| 术语 | 跟用户这么说 |
|------|-------------|
| **域名** | "你网站的地址,比如 `example.com`。就像门牌号,全世界只有一个,得买。" |
| **NS 记录(域名服务器)** | "相当于你域名的'户籍登记地'。改 NS = 把域名的管理权交给 Cloudflare。改这一处,以后所有解析都在 CF 后台做。" |
| **DNS 解析** | "'名字 → 地址'的对照表。浏览器输入 example.com,靠它查到你机器的地址。" |
| **Cloudflare** | "一个全球大公司,管着很多网站的'门牌 → 地址'对照,还顺带提供免费 HTTPS 和防攻击。免费档就够用。" |
| **隧道(Tunnel)** | "一条从你电脑主动连出去、到 Cloudflare 的加密通道。你的网站不对外开端口,CF 替你接待访客,再把请求送进来。反了——不是你开大门等人,是你的机器主动去敲 CF 的门。" |
| **cloudflared** | "Cloudflare 官方的小工具,负责维持上面那条隧道。装一次,以后开机自动连。" |
| **Token** | "隧道的'通行证',一串乱码。写进配置文件,cloudflared 拿着它才能连上你的隧道。" |
| **AccessKey(阿里云)** | "阿里云的'钥匙',DDNS 脚本用它改你的域名解析。只给'修改 DNS'这一个权限就够,别给多了。" |
| **HTTPS / 证书** | "网址前面那个小锁🔒。浏览器要求网站必须带这个锁才让用摄像头/麦克风。Cloudflare 免费自动办,你不用管。" |
| **IPv6** | "新一代网络地址。你家的宽带如果支持,就能被全世界直接访问,不用端口转发。" |
| **DDNS** | "'自动更新的 DNS'。你的家庭宽带地址经常变,DDNS 脚本每 5 分钟把你的新地址写进域名解析,域名永远指向你。" |

## 先问清楚(agent 收集)

1. 有没有域名?在哪家注册商?(没有 → 见下方"买域名",这是硬门槛,agent 替代不了)
2. 有没有 Cloudflare 账号?(决定走模式 A)
3. 站点的实际用途?(纯展示 → 模式 A 足够;要 WebRTC 通话 → 模式 B 更完整)

## 买域名(没有域名时)

**跟用户说:**
"域名就像门牌号,全世界唯一,得买一个。费用大概每年 10-80 块。"

**在哪买(按用户所在地推荐):**

| 用户情况 | 推荐 | 价格参考 |
|----------|------|----------|
| 国内用户,要开发票/备案方便 | 阿里云万小评 / 腾讯云 DNSPod | `.com` 约 70-80 元/年,`.top`/`.xyz` 几块钱/年 |
| 国际,想要最便宜 | Cloudflare Registrar(直接在 CF 买,后续 NS 一步到位) | `.com` 约 80 元/年,按成本价无加价 |
| 国际,品牌好听 | Namecheap / Porkbun | `.com` 约 60-70 元/年 |

**常规流程(用户操作):**
1. 上面选一家,注册账号 → 搜索想要的域名(如 `myname.com`)
2. 加入购物车 → 结算(年付最划算)
3. 买完把**域名**和**注册商**告诉我,后面接入 Cloudflare 的步骤我给你拼好命令复制粘贴

> **注意:** 本框架不需要 ICP 备案(Cloudflare 托管的域名在国内访问速度可能偏慢,
> 这是用户权衡的事——agent 如实告知即可,别替用户决定)。IPv6 直连模式同样不强制备案。

## 模式决策

**先跑 IPv6 检测(agent 执行)**:站点启动后打开 `http://localhost:8888/ipv6-test`,
页面给一句话结论(ready / partial / none),按结论决策:
**注意**:`ipv6-test` 模块需在 config.json 里 `"enabled": true` 才加载——
建站 playbook 已建议默认启用;若 404,先检查 config.json 的模块条目。

| 条件 | 模式 |
|------|------|
| 有域名 + 有 CF 账号(大多数) | **A: CF Tunnel** |
| 有域名 + ipv6-test = ready + 想要完整 P2P 通话 | **B: IPv6 直连 + DDNS** |

**两行同时满足时(有 CF 账号 + ready):默认 A**——除非用户明确要完整
WebRTC 通话才走 B。问一句"你的网站需要访客直接打语音/视频电话吗?"即可区分。

**IPv6 不是困难模式,别把它想复杂:** 国内三大运营商基本都已默认开通 IPv6,
家庭宽带普遍可用。常见情况只是路由器里的 IPv6 防火墙需要放行——登录路由器
后台放行 443 即可,通常一分钟的事。ipv6-test 显示 partial(有地址出站不通)
时,先让用户去路由器放行,再重测,不要直接退回模式 A。

模式 A:零入站端口、家宽 IP 不暴露、开箱即用。
模式 B:不经第三方、WebRTC 完整,但需要路由器配置。

---

## 模式 A:Cloudflare Tunnel(推荐)

### Step 1 域名接入 Cloudflare —— 用户

agent 说:"把域名加到 Cloudflare:登录 dash.cloudflare.com → Add site →
输入你的域名 → 选 Free 计划 → 按提示把注册商的 NS 记录改成 CF 分配的两个。
改完告诉我,我这边验证。"

**跟用户说清三件事(这一步最容易卡住用户):**

1. **想不起来域名在哪注册的?** 去翻购买记录/邮箱里的订单——注册商就是当初卖你域名的那家
   (阿里云、腾讯云、Namecheap……)。NS 记录就在那家后台里。
2. **改 NS 不是改 DNS 解析记录。** NS 是"域名的户籍登记地",改它 = 把域名管理权
   交给 Cloudflare;以后所有解析都在 CF 后台做,不用再碰注册商。
3. **改完不是立刻生效**(传播几分钟到几小时)。用户容易以为点错了反复折腾——
   给用户的**确认锚点**:Cloudflare 后台里域名状态从"等待激活"变成
   **"Active(已激活)"**、界面出现橙云图标——看到这个就对了,剩下传播等待交给 agent 验证。

**agent 验证**(NS 生效后):
```bash
nslookup -type=NS example.com    # 两个 NS 应指向 *.ns.cloudflare.com
```

### Step 2 安装 cloudflared —— agent

优先用仓库自带脚本(自动跳过已存在的):
```bash
# Windows
powershell -ExecutionPolicy Bypass -File scripts\get_cloudflared.ps1
# Linux
bash scripts/get_cloudflared.sh
```
验证:`bin/cloudflared.exe --version`(或 Linux 无 .exe 后缀)有版本号即成功。
下载失败(网络问题)→ 手动:https://github.com/cloudflare/cloudflared/releases/latest
选 `cloudflared-windows-amd64.exe`(或 linux 对应架构),放到 `bin/`。

> 依赖说明:cloudflared 是**运行时二进制**,不入库(54MB,已 gitignore),
> 克隆后跑一次脚本即可。`start.bat`/`start.sh` 会自动检测 `bin/cloudflared.exe`。

### Step 3 创建隧道 —— agent(需用户在浏览器授权一次)

```bash
bin/cloudflared.exe tunnel login    # Windows;Linux 直接 cloudflared tunnel login
```
这一步会打开浏览器让用户选域名授权——**必须域名主人本人点**(CF 的安全设计)。
告诉用户:"浏览器会打开 Cloudflare 页面,列出你的域名,点 Authorize 即可。"

```bash
bin/cloudflared.exe tunnel create p2node   # 记下输出的 Tunnel ID / token
```

**CF 权限说明(用户问起时照抄):**
- 域名进 CF 后,CF 会自动获得该域名的 DNS 管理权(这是 NS 交接的意思)
- Zero Trust 面板(Tunnels 所在)免费档可用,无需付费
- 不需要用户给 CF 任何额外权限——域名主人身份就是全部权限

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

打开 `http://localhost:8888/ipv6-test`(与模式决策同一页面):
- **ready** → 继续模式 B
- **partial** → 先让用户去路由器放行 IPv6 防火墙,再重测,别急着退回模式 A
- **none** → 退回模式 A,明确告诉用户"你的网络没有全球 IPv6 地址,走 CF Tunnel"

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
