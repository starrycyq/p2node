#!/usr/bin/env php
<?php
/**
 * Caddyfile 自动生成脚本
 *
 * 从 data/ddns_config.json 读取域名,生成 Caddyfile
 * Caddy 会自动申请 Let's Encrypt 证书,无需手动配置
 *
 * 支持三种部署模式:
 *   1. HTTP 模式(裸 IPv6):Caddy 监听 HTTP,无 TLS
 *   2. HTTPS 模式:Caddy 自动申请证书,监听 443/8443
 *   3. CF Tunnel 模式:cloudflared 转发到本地,Caddy 只监听 HTTP(TLS 由 CF 边缘处理)
 *
 * 用法: php scripts/generate_caddyfile.php
 * 或 start.bat 自动调用
 */

$root = dirname(__DIR__);
$configFile = "$root/data/ddns_config.json";

if (!file_exists($configFile)) {
    fwrite(STDERR, "错误: data/ddns_config.json 不存在\n");
    fwrite(STDERR, "请先配置 DDNS,见 README.md 的 DDNS 配置章节\n");
    exit(1);
}

$config = json_decode(file_get_contents($configFile), true);
if (!$config || empty($config['domain'])) {
    fwrite(STDERR, "错误: ddns_config.json 中未配置 domain 字段\n");
    exit(1);
}

$domain = $config['domain'];
$rrList = $config['rr_list'] ?? ['@'];
$port = getenv('P2NODE_PORT') ?: '8888';
$signalPort = getenv('SIGNAL_PORT') ?: '8090';
// 优先环境变量,其次配置文件,最后默认 443
$httpsPort = getenv('P2NODE_HTTPS_PORT') ?: ($config['https_port'] ?? '443');

// 生成所有需要证书的域名(非 443 端口需要加 :port)
$portSuffix = ($httpsPort !== '443') ? ":$httpsPort" : '';
$domains = [];
foreach ($rrList as $rr) {
    $d = ($rr === '@') ? $domain : "$rr.$domain";
    $domains[] = $d . $portSuffix;
}

// 检查是否使用 CF Tunnel 模式
$cfTunnelMode = getenv('CF_TUNNEL_MODE') ?: ($config['cf_tunnel'] ?? false);

if ($cfTunnelMode) {
    // CF Tunnel 模式:监听所有 Host(CF 边缘处理 HTTPS),本地不需要证书
    $domainsLine = ":$httpsPort";
    $bindLine = '';
    $tlsBlock = '    # CF Tunnel 模式:TLS 由 Cloudflare 边缘处理,本地不需要证书';
    $challengeNote = "# 证书验证:无需(CF Tunnel 模式,TLS 由 Cloudflare 边缘处理)";
} else {
    $domainsLine = implode(', ', $domains);
    $bindLine = '    bind [::]';

    // 检查是否使用 DNS-01 验证(需要阿里云插件版 Caddy + 凭证)
    $useDnsChallenge = !empty($config['access_key_id']) && !empty($config['access_key_secret']);

    // 阿里云凭证优先用环境变量(避免凭证出现在 Caddyfile 里)
    $aliKeyId = getenv('ALICLOUD_ACCESS_KEY_ID') ?: ($config['access_key_id'] ?? '');
    $aliKeySecret = getenv('ALICLOUD_ACCESS_KEY_SECRET') ?: ($config['access_key_secret'] ?? '');

    if ($useDnsChallenge) {
        if (getenv('ALICLOUD_ACCESS_KEY_ID') && getenv('ALICLOUD_ACCESS_KEY_SECRET')) {
            $tlsBlock = <<<TLS
    tls {
        dns alidns {
            access_key_id {\$ALICLOUD_ACCESS_KEY_ID}
            access_key_secret {\$ALICLOUD_ACCESS_KEY_SECRET}
        }
    }
TLS;
        } else {
            $tlsBlock = <<<TLS
    # 警告: 凭证明文写入本文件,建议改用环境变量
    tls {
        dns alidns {
            access_key_id {$aliKeyId}
            access_key_secret {$aliKeySecret}
        }
    }
TLS;
        }
        $challengeNote = "# 证书验证:DNS-01 (alidns DNS API,不需要 Let's Encrypt 访问本机)";
    } else {
        $tlsBlock = '    # tls 自动管理(Caddy 默认,使用 TLS-ALPN-01 验证)';
        $challengeNote = "# 证书验证:TLS-ALPN-01 (需要 Let's Encrypt 服务器能访问本机 443 端口)";
    }
}

$caddyfile = <<<CADDY
# P2Node Caddyfile - 自动生成,请勿手动修改
# 生成时间: {{TIME}}
# 域名: {{DOMAINS}}
# PHP: localhost:{{PHP_PORT}}
# Node.js WebSocket: localhost:{{SIGNAL_PORT}}
# HTTPS 端口: {{HTTPS_PORT}}
#
# 说明:
#   - Caddy 默认会监听 80(http)和 443(https),http 自动 308 跳转到 https
#   - 证书自动申请并续期,存储在 data/caddy/
#   - reverse_proxy 默认会传递 X-Forwarded-For / X-Forwarded-Proto,无需显式配置
#   {$challengeNote}

{
    # 全局选项
    # 证书自动存储到 data/caddy/
    storage file_system {
        root {$root}/data/caddy
    }
    # 邮箱用于 Let's Encrypt 证书到期提醒(可选,建议配置)
    # email you@example.com
    # 关闭 admin API(避免端口 2019 被外部访问)
    admin off
}

{{DOMAINS}} {
{$bindLine}

{$tlsBlock}

    # WebSocket 信令服务反代:/ws → Node.js(放在 PHP 之前,优先匹配)
    reverse_proxy /ws localhost:{{SIGNAL_PORT}}

    # PHP HTTP 服务反代(其他所有路径)
    reverse_proxy localhost:{{PHP_PORT}} {
        # 传递真实客户端 IP(Caddy 默认传 X-Forwarded-For,这里补 X-Real-IP)
        header_up X-Real-IP {remote_host}
    }
}

CADDY;

// 替换占位符
$caddyfile = str_replace(
    ['{{TIME}}', '{{DOMAINS}}', '{{PHP_PORT}}', '{{SIGNAL_PORT}}', '{{HTTPS_PORT}}', '{{DOMAIN}}'],
    [date('Y-m-d H:i:s'), $domainsLine, $port, $signalPort, $httpsPort, $domain],
    $caddyfile
);

// 写入文件
$caddyfilePath = "$root/Caddyfile";
file_put_contents($caddyfilePath, $caddyfile);

echo "已生成 Caddyfile: $caddyfilePath\n";
echo "域名: $domainsLine\n";
echo "PHP: localhost:$port\n";
echo "WebSocket: localhost:$signalPort (/ws 路径)\n";
echo "HTTPS 端口: $httpsPort\n";
if ($cfTunnelMode) {
    echo "模式: CF Tunnel(TLS 由 Cloudflare 边缘处理)\n";
}
echo "\n";
echo "下一步:\n";
echo "  1. 下载 Caddy: https://caddyserver.com/download (Windows 64bit)\n";
echo "  2. 把 caddy.exe 放到 bin/caddy.exe\n";
echo "  3. 双击 start.bat,会自动启动 Caddy + PHP + Node.js\n";
echo "  4. 访问 https://$domain" . ($portSuffix ? ":$httpsPort" : "") . "\n";
echo "\n";
if (!$cfTunnelMode) {
    echo "首次启动时 Caddy 会自动申请 Let's Encrypt 证书,可能需要 10-30 秒。\n";
}
