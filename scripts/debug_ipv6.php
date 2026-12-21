<?php
// P2Node IPv6 / DDNS / 防火墙 诊断工具
// 用法: php scripts/debug_ipv6.php
// 或浏览器访问 http://localhost:8888/scripts/debug_ipv6.php (需放到 www 下)

echo "============================================================\n";
echo " P2Node 网络诊断\n";
echo "============================================================\n\n";

// ===== 1. 本机 IPv6 地址 =====
echo "[1] 本机 IPv6 地址\n";
echo "------------------------------------------------------------\n";
$output = [];
exec('ipconfig', $output);
$ipv6Found = [];
$interface = '';
foreach ($output as $line) {
    // 适配中英文 Windows
    if (preg_match('/^(adapter|适配器|Ethernet|以太网|无线|Wi-Fi|WLAN)[^:]*:/i', trim($line), $m)) {
        $interface = trim($line);
    }
    if (preg_match('/IPv6[地址:\s]*(.+)/i', $line, $m)) {
        $addr = trim($m[1]);
        // 过滤掉临时地址和链路本地地址
        if (strpos($addr, 'fe80::') === 0) continue;
        if (strpos($addr, '(') !== false) {
            $addr = trim(explode('(', $addr)[0]);
        }
        // 优先全球单播地址(2400-2f00 开头是中国 IPv6)
        $ipv6Found[] = ['interface' => $interface, 'addr' => $addr];
        echo "  接口: $interface\n";
        echo "  地址: $addr\n";
        // 判断是临时还是稳定
        if (stripos($line, 'temporary') !== false || stripos($line, '临时') !== false) {
            echo "  类型: 临时地址(可能变化)\n";
        } else {
            echo "  类型: 稳定地址\n";
        }
        echo "\n";
    }
}
if (empty($ipv6Found)) {
    echo "  [警告] 未找到全球 IPv6 地址!你的网络可能不支持 IPv6。\n";
    echo "  请联系运营商开通 IPv6,或检查路由器 IPv6 设置。\n\n";
}

// ===== 2. DDNS 配置状态 =====
echo "[2] DDNS 配置状态\n";
echo "------------------------------------------------------------\n";
$ddnsConfigFile = dirname(__DIR__) . '/data/ddns_config.json';
if (file_exists($ddnsConfigFile)) {
    $config = json_decode(file_get_contents($ddnsConfigFile), true);
    if ($config) {
        echo "  域名:     " . ($config['domain'] ?? '(未设置)') . "\n";
        echo "  RR列表:   " . implode(', ', $config['rr_list'] ?? ['@']) . "\n";
        echo "  Key ID:   " . substr($config['access_key_id'] ?? '', 0, 8) . "...\n";
        echo "  Key Secret: " . (isset($config['access_key_secret']) ? '已设置(' . strlen($config['access_key_secret']) . '字符)' : '未设置') . "\n";
    } else {
        echo "  [错误] ddns_config.json 格式错误\n";
    }
} else {
    echo "  [警告] data/ddns_config.json 不存在\n";
    echo "  DDNS 未配置,域名解析不会自动更新。\n";
}

// 上次 DDNS 运行记录
$lastIpFile = dirname(__DIR__) . '/scripts/ddns_last_ip.txt';
if (file_exists($lastIpFile)) {
    $lastIp = trim(file_get_contents($lastIpFile));
    $mtime = filemtime($lastIpFile);
    echo "  上次更新 IP: $lastIp\n";
    echo "  更新时间:    " . date('Y-m-d H:i:s', $mtime) . "\n";
    $age = time() - $mtime;
    if ($age > 600) {
        echo "  [警告] 距上次更新已超过 10 分钟,建议运行 DDNS 同步\n";
    }
    // 检查当前 IP 是否和上次同步的一致
    $currentGlobalIp = '';
    foreach ($ipv6Found as $ip) {
        if (strpos($ip['addr'], '240') === 0 || strpos($ip['addr'], '2001') === 0) {
            $currentGlobalIp = $ip['addr'];
            break;
        }
    }
    if ($currentGlobalIp && $lastIp && $currentGlobalIp !== $lastIp) {
        echo "  [严重] 当前 IPv6 ($currentGlobalIp) 与上次同步的 ($lastIp) 不一致!\n";
        echo "  >>> 这就是手机无法访问的原因!请运行:php scripts/ddns_aliyun.php\n";
    } elseif ($currentGlobalIp && $lastIp) {
        echo "  [正常] 当前 IPv6 与上次同步的一致\n";
    }
} else {
    echo "  上次更新 IP: (无记录,DDNS 从未运行过)\n";
}
echo "\n";

// ===== 3. 防火墙规则 =====
echo "[3] 防火墙规则(8888/8090)\n";
echo "------------------------------------------------------------\n";
$output = [];
exec('powershell -Command "Get-NetFirewallRule -DisplayName \'P2Node*\' | Select-Object DisplayName,Enabled,Direction,Action | Format-Table -AutoSize"', $output);
$ruleText = implode("\n", $output);
if (strpos($ruleText, 'P2Node') !== false) {
    echo $ruleText . "\n";
} else {
    echo "  [警告] 未找到 P2Node 防火墙规则\n";
    echo "  请以管理员身份运行: powershell -ExecutionPolicy Bypass -File scripts\\firewall_rules.ps1\n\n";
}
echo "\n";

// ===== 4. 服务监听状态 =====
echo "[4] 服务监听状态\n";
echo "------------------------------------------------------------\n";
$output = [];
exec('netstat -ano | findstr "8888 8090"', $output);
if (empty($output)) {
    echo "  [警告] 8888 和 8090 端口都没有监听!\n";
    echo "  请双击 start.bat 启动服务。\n";
} else {
    foreach ($output as $line) {
        echo "  " . trim($line) . "\n";
    }
}
echo "\n";

// ===== 5. 域名解析(如果配置了 DDNS) =====
if (file_exists($ddnsConfigFile)) {
    $config = json_decode(file_get_contents($ddnsConfigFile), true);
    $domain = $config['domain'] ?? '';
    $rrList = $config['rr_list'] ?? ['@'];
    if ($domain) {
        echo "[5] 域名解析检查\n";
        echo "------------------------------------------------------------\n";
        foreach ($rrList as $rr) {
            $fullDomain = ($rr === '@') ? $domain : $rr . '.' . $domain;
            $output = [];
            exec("nslookup -type=AAAA $fullDomain", $output);
            $result = implode("\n", $output);
            echo "  $fullDomain:\n";
            // 提取 IPv6 地址
            if (preg_match_all('/([0-9a-fA-F]{1,4}:[0-9a-fA-F]{1,4}:[0-9a-fA-F:]+)/i', $result, $matches)) {
                foreach ($matches[1] as $resolvedIp) {
                    if (strpos($resolvedIp, 'fe80::') === 0) continue;
                    echo "    解析到: $resolvedIp\n";
                }
            } else {
                echo "    [警告] 未解析到 IPv6 地址(AAAA 记录)\n";
            }
        }
        echo "\n";
    }
}

// ===== 6. 手机访问排查建议 =====
echo "[6] 手机访问排查建议\n";
echo "------------------------------------------------------------\n";
echo "  1. 确认手机使用移动数据(4G/5G),不是 WiFi\n";
echo "     (家庭 WiFi 可能不走 IPv6,或被路由器隔离)\n";
echo "  2. 确认手机网络支持 IPv6:\n";
echo "     访问 https://test-ipv6.com 看是否拿到 IPv6 地址\n";
echo "  3. 确认域名解析正确:\n";
echo "     手机浏览器访问 http://[你的IPv6]:8888 测试直连\n";
echo "     如果直连能访问但域名不能,是 DDNS 没更新\n";
echo "  4. 确认路由器/光猫放行端口:\n";
echo "     即使电脑防火墙放行了,路由器/光猫的安全策略可能阻止入站\n";
echo "     登录路由器后台,检查 IPv6 防火墙/端口转发设置\n";
echo "  5. 如果以上都没问题,可能是运营商封了入站端口\n";
echo "     尝试换端口:php start.php 80 或 php start.php 443\n";
echo "\n";

echo "============================================================\n";
echo " 诊断完成\n";
echo "============================================================\n";
