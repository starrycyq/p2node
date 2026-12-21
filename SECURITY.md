# 安全政策

## 报告漏洞

发现安全问题？请通过以下任一方式报告：

- 在 GitHub 提交 [Security](https://github.com/OWNER/p2node/security/advisories/new) 形式的私密 issue(GitHub Security Advisories,仅维护者可见)
- 邮件联系维护者(见 README)

请勿在公共 issue 里公开漏洞细节,给维护者留出修复窗口。

## 框架自带的安全机制

框架默认值已按公网暴露标准设计,克隆后无需额外配置:

| 机制 | 实现 |
|------|------|
| 后台密码 | `password_hash()` 哈希存储,绝不明文;`Auth::login()` 用 `password_verify()` |
| API Token | `hash_equals()` 恒定时间比较,Token 可后台一键轮换(旧 Token 立即失效) |
| CSRF | 所有后台写操作强制 `Session::validateCsrf()`,`hash_equals()` 比较 |
| 登录防爆破 | 登录失败 5 次/15 分钟锁定 |
| 公开 POST 端点 | `RateLimit::check()` 限流 + 蜜罐字段 |
| 路径遍历 | 用户输入拼接路径一律 `basename()`;`www/router.php` 用 `realpath()` 校验 |
| 文件上传 | `Request::validateUpload()` 做 MIME 检测;静态文件路由禁止 PHP 执行 |
| 输出转义 | `Template::escape()`(`htmlspecialchars`)处理所有用户内容 |
| 原子写 | `Storage` 写 JSON 用 tmp+rename,避免半写损坏 |

## 内置巡检

启用 `security` 核心模块后,后台「安全巡检」页提供 13 项只读检查:
端口暴露、防火墙、DNS 漂移、外联连接、敏感凭据泄露、上传目录权限、登录爆破迹象、HTTPS、文件权限等。纯只读,不修改系统。

## 你需要知道的责任边界

**P2Node 把公网访问的能力交到你手上**,但暴露面取决于部署模式:

- **CF Tunnel 模式(推荐)**:零入站端口,家宽 IP 不暴露,CF 边缘处理 TLS。
  暴露面最小,安全巡检的端口检查项基本天然通过
- **IPv6 直连模式(进阶)**:机器 IP 可被直接访问,出问题时 ISP 和责任方都指向你。
  请使用强密码(安装向导强制 ≥8 位),不要沿用默认配置

两种模式共同的要求:

- 不要安装不需要的模块,每个启用的模块都是一个攻击面
- 定期查看「安全巡检」页,关注爆破迹象和凭据泄露告警
- 敏感数据不要放 `data/` 以外;`data/` 已在 `.gitignore` 排除,勿手动入库

"完全掌控"的另一面是"完全负责"。这不是吓唬人——是自建服务器的诚实契约。
