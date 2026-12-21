<?php

// P2Node 安全巡检引擎
// 纯只读检查：端口、防火墙、DNS 漂移、外联连接、敏感凭据、上传目录、登录爆破、HTTPS、文件权限
class SecurityCheck
{
    public static function run()
    {
        return [
            'system'     => self::checkSystem(),
            'headers'    => self::checkHeaders(),
            'auth'       => self::checkAuth(),
            'gitignore'  => self::checkGitignore(),
            'ports'      => self::checkPorts(),
            'firewall'   => self::checkFirewall(),
            'dns'        => self::checkDns(),
            'outbound'   => self::checkOutbound(),
            'secrets'    => self::checkSecrets(),
            'uploads'    => self::checkUploads(),
            'bruteforce' => self::checkBruteForce(),
            'https'      => self::checkHttps(),
            'files'      => self::checkFilePerms(),
            'os_audit'   => self::checkOsAudit(),
        ];
    }

    public static function summary($checks)
    {
        $counts = ['ok' => 0, 'warn' => 0, 'danger' => 0];
        foreach ($checks as $c) {
            $counts[$c['status']] = ($counts[$c['status']] ?? 0) + 1;
        }
        return $counts;
    }

    private static function result($status, $title, $detail, $action = null)
    {
        return ['status' => $status, 'title' => $title, 'detail' => $detail, 'action' => $action];
    }

    public static function isWindows()
    {
        return DIRECTORY_SEPARATOR === '\\' || stripos(PHP_OS, 'WIN') === 0;
    }

    private static function runCmd($cmd)
    {
        if (!function_exists('exec') || !is_callable('exec')) return [];
        $output = [];
        @exec($cmd . ' 2>&1', $output, $code);
        return $output;
    }

    // ================= 系统 / PHP 环境 =================
    private static function checkSystem()
    {
        $php = phpversion();
        $warnings = [];

        if (ini_get('display_errors')) {
            $warnings[] = 'php.ini display_errors 已开启（生产应关闭，否则错误信息会暴露给访客）';
        }
        if (ini_get('expose_php')) {
            $warnings[] = 'php.ini expose_php 已开启（响应头会暴露 PHP 版本）';
        }
        if (Config::get('site.debug', false)) {
            $warnings[] = '站点 debug 模式开启（错误会回显堆栈，勿在公网开启）';
        }

        if (empty($warnings)) {
            return self::result('ok', 'PHP 运行环境', "PHP {$php}，关键配置正常");
        }
        return self::result('warn', 'PHP 运行环境', "PHP {$php}。" . implode('；', $warnings));
    }

    // ================= 安全响应头 =================
    private static function checkHeaders()
    {
        if (Config::get('security.headers.enabled', false)) {
            return self::result('ok', '安全响应头', '已开启（X-Frame-Options / nosniff / Referrer-Policy / Permissions-Policy）');
        }
        return self::result('warn', '安全响应头', '未开启——缺少 X-Frame-Options 等防护，后台页面存在点击劫持风险', 'enable_headers');
    }

    // ================= 认证机制 =================
    private static function checkAuth()
    {
        if (!Config::get('admin.installed')) {
            return self::result('danger', '认证机制', '站点尚未安装，请先完成安装向导');
        }
        $issues = [];
        if (empty(Config::get('admin.password', ''))) {
            $issues[] = '管理员密码未设置';
        }
        if (empty(Config::get('api.token', ''))) {
            $issues[] = 'API Token 为空';
        }
        if (empty($issues)) {
            return self::result('ok', '认证机制', '密码哈希存储 + API Token + 登录 5 次/15 分钟锁定，均正常');
        }
        return self::result('warn', '认证机制', implode('；', $issues));
    }

    // ================= data 目录是否被 git 排除 =================
    private static function checkGitignore()
    {
        $gi = ROOT_DIR . '/.gitignore';
        if (!is_file($gi)) {
            return self::result('warn', '数据目录', '缺少 .gitignore——data/（含配置与密钥）若被 git 提交将泄露', 'gitignore');
        }
        $content = file_get_contents($gi);
        if (str_contains($content, 'data/')) {
            return self::result('ok', '数据目录', 'data/ 已在 .gitignore 中排除，配置与密钥不会被提交');
        }
        return self::result('warn', '数据目录', '.gitignore 未排除 data/——配置与密钥有被提交风险', 'gitignore');
    }

    // ================= 监听端口 =================
    // 策略：不是"非框架端口就报风险"，而是按进程归属分类——
    //   - 框架自身端口          → 正常
    //   - 已知系统服务/工具端口 → 信息提示（DNS/RPC/SMB/Hyper-V 等属于系统正常行为）
    //   - 高危端口（RDP/Telnet/数据库）→ 风险
    //   - 未知进程的端口        → 需要关注（才可能是异常程序/后门）
    private static function checkPorts()
    {
        $listeners = self::listeningPorts();
        if ($listeners === null) {
            return self::result('warn', '监听端口', '无法读取监听列表（exec 被禁用或命令不可用）');
        }
        if (empty($listeners)) {
            return self::result('ok', '监听端口', '未发现对全网开放的监听端口');
        }

        $expected = [80, 443, 8080, 8443, 8888, 8090, 9000];
        $framework = [];
        $system = [];
        $unknown = [];
        $risky = [];

        foreach ($listeners as $l) {
            if (in_array($l['port'], $expected, true)) {
                $framework[] = $l['port'];
                continue;
            }
            $cat = self::classifyPort($l);
            if ($cat === 'risky') $risky[] = $l;
            elseif ($cat === 'system') $system[] = $l;
            else $unknown[] = $l;
        }

        $note = [];
        if ($framework) $note[] = '框架端口 ' . implode('/', array_unique($framework)) . ' 开放（正常）';
        if ($system) {
            $s = [];
            foreach ($system as $l) $s[] = $l['port'] . '→' . $l['proc'] . ($l['desc'] ? '(' . $l['desc'] . ')' : '');
            $note[] = '系统服务端口 ' . implode(' ', array_slice($s, 0, 6)) . (count($s) > 6 ? ' 等' . count($s) . '个' : '');
        }
        $noteStr = $note ? '（' . implode('；', $note) . '）' : '';

        if ($risky) {
            $r = [];
            foreach ($risky as $l) $r[] = $l['port'] . '(' . $l['proc'] . ')' . ($l['desc'] ? ' ' . $l['desc'] : '');
            return self::result('danger', '监听端口', '高危端口对全网开放: ' . implode(', ', $r) . $noteStr . '。若不需要请关闭服务或用防火墙限制入站');
        }
        if ($unknown) {
            $u = [];
            foreach ($unknown as $l) $u[] = $l['port'] . '(' . $l['proc'] . ')';
            return self::result('warn', '监听端口', '未知进程端口对全网开放: ' . implode(', ', $u) . $noteStr . '。请确认是否为你安装的程序');
        }
        return self::result('ok', '监听端口', $noteStr ? trim($noteStr, '（）') : '仅框架端口开放');
    }

    // 采集所有全网开放(0.0.0.0/::/*)的监听端口，附进程归属
    private static function listeningPorts()
    {
        if (self::isWindows()) {
            $out = self::runCmd('netstat -ano -p tcp');
            if (empty($out)) return null;
            $procs = self::processNames();
            $result = [];
            foreach ($out as $line) {
                $line = trim(preg_replace('/\s+/', ' ', $line));
                if (stripos($line, 'LISTENING') === false) continue;
                if (!preg_match('/^TCP\s+(\S+):(\d+)\s+\S+\s+LISTENING\s+(\d+)$/', $line, $m)) continue;
                $addr = $m[1];
                if ($addr !== '0.0.0.0' && $addr !== '[::]' && $addr !== '::') continue;
                $port = (int)$m[2];
                $pid = (int)$m[3];
                $proc = $procs[$pid] ?? ('PID' . $pid);
                $result[] = ['port' => $port, 'proc' => $proc, 'desc' => self::portDesc($port, $proc)];
            }
            return $result;
        }

        $out = self::runCmd('ss -tlnp');
        if (empty($out)) $out = self::runCmd('netstat -tlnp');
        if (empty($out)) return null;
        $result = [];
        foreach ($out as $line) {
            $line = trim(preg_replace('/\s+/', ' ', $line));
            if (stripos($line, 'LISTEN') === false) continue;
            if (!preg_match('/([0-9a-fA-F.*]+):(\d{1,5})\s+\S+\s+LISTEN/', $line, $m)) continue;
            $addr = $m[1];
            if ($addr !== '0.0.0.0' && $addr !== '*' && $addr !== '::' && $addr !== '[::]') continue;
            $proc = '?';
            if (preg_match('/users:\(\(\"([^"]+)\"/', $line, $pm)) $proc = $pm[1];
            $port = (int)$m[2];
            $result[] = ['port' => $port, 'proc' => $proc, 'desc' => self::portDesc($port, $proc)];
        }
        return $result;
    }

    // Windows: tasklist 一次性建立 PID → 进程名 映射
    private static function processNames()
    {
        $out = self::runCmd('tasklist /fo csv /nh');
        $map = [];
        foreach ($out as $line) {
            if (preg_match('/^"([^"]+)","(\d+)"/', trim($line), $m)) {
                $map[(int)$m[2]] = $m[1];
            }
        }
        return $map;
    }

    // 端口分类：risky / system / unknown
    private static function classifyPort($l)
    {
        $port = $l['port'];
        $proc = strtolower($l['proc']);

        $riskyPorts = [21, 23, 3389, 5900, 1433, 3306, 6379, 27017, 11211];
        if (in_array($port, $riskyPorts, true)) return 'risky';

        $sysPorts = [53, 135, 137, 138, 139, 445, 500, 1900, 2179, 2869, 5040, 5353, 5357, 5358];
        if (in_array($port, $sysPorts, true)) return 'system';

        if ($port >= 49152 && $port <= 65535) return 'system'; // RPC 动态端口

        $sysProcs = ['svchost', 'system', 'services', 'lsass', 'csrss'];
        if (in_array($proc, $sysProcs, true)) return 'system';

        return 'unknown';
    }

    // 端口说明（让用户看得懂而不是被吓到）
    private static function portDesc($port, $proc)
    {
        $map = [
            53 => 'DNS', 135 => 'RPC', 137 => 'NetBIOS', 138 => 'NetBIOS', 139 => 'NetBIOS',
            445 => 'SMB共享', 500 => 'ISAKMP', 1900 => 'UPnP', 2179 => 'Hyper-V',
            2869 => 'UPnP', 5040 => '设备平台', 5353 => 'mDNS', 5357 => '设备发现', 5358 => '设备发现',
            21 => 'FTP', 23 => 'Telnet', 3389 => '远程桌面', 5900 => 'VNC',
            1433 => 'MSSQL', 3306 => 'MySQL', 6379 => 'Redis', 27017 => 'MongoDB', 11211 => 'Memcached',
            8080 => '备用Web', 8443 => '备用HTTPS', 9000 => '备用服务',
        ];
        if (isset($map[$port])) return $map[$port];
        return '';
    }

    // ================= 防火墙 =================
    private static function checkFirewall()
    {
        if (self::isWindows()) {
            $out = self::runCmd('netsh advfirewall show allprofiles');
            if (empty($out)) return self::result('warn', '防火墙', '无法读取防火墙状态（exec 被禁用）');
            $text = implode("\n", $out);
            $off = [];
            $on = [];
            $profile = null;
            foreach (explode("\n", $text) as $line) {
                $line = trim(preg_replace('/\s+/', ' ', $line));
                if (preg_match('/^(.+?) Profile Settings:$/', $line, $m)) {
                    $profile = $m[1];
                } elseif ($profile !== null && preg_match('/^State (ON|OFF)$/', $line, $m)) {
                    if ($m[1] === 'ON') $on[] = $profile;
                    else $off[] = $profile;
                    $profile = null;
                }
            }
            if ($off) {
                return self::result('danger', '防火墙', '防火墙未全部开启，关闭中的配置文件: ' . implode(', ', $off) . '（Windows 默认应全开，防止端口暴露）', 'firewall');
            }
            if ($on) {
                return self::result('ok', '防火墙', 'Windows 防火墙全部开启（' . implode(', ', $on) . '）');
            }
            return self::result('warn', '防火墙', '无法解析防火墙状态');
        }

        $ufw = self::runCmd('ufw status');
        $text = implode("\n", $ufw);
        if (stripos($text, 'Status: active') !== false || stripos($text, 'Status: Active') !== false) {
            return self::result('ok', '防火墙', 'UFW 已启用');
        }
        if (stripos($text, 'Status: inactive') !== false || stripos($text, 'Status: Inactive') !== false) {
            return self::result('danger', '防火墙', 'UFW 未启用', 'firewall');
        }
        $iptables = self::runCmd('iptables -L INPUT -n');
        if (!empty($iptables)) {
            foreach ($iptables as $line) {
                if (str_contains($line, 'INPUT') && str_contains($line, 'policy ACCEPT')) {
                    return self::result('warn', '防火墙', 'iptables INPUT 默认 ACCEPT——建议默认 DROP + 白名单放行', 'firewall');
                }
            }
            return self::result('ok', '防火墙', 'iptables INPUT 规则存在');
        }
        return self::result('warn', '防火墙', '未能检测到防火墙（ufw/iptables 不可用）');
    }

    // ================= DNS 漂移 =================
    private static function checkDns()
    {
        $cfgFile = DATA_DIR . '/ddns_config.json';
        if (!is_file($cfgFile)) {
            return self::result('warn', 'DNS 漂移', '未配置 DDNS（无 data/ddns_config.json），无法比对域名指向');
        }
        $cfg = json_decode(file_get_contents($cfgFile), true) ?? [];
        $domain = $cfg['domain'] ?? '';
        if (!$domain) {
            return self::result('warn', 'DNS 漂移', 'ddns_config.json 缺少 domain 字段');
        }

        $records = @dns_get_record($domain, DNS_AAAA);
        $dnsAddrs = array_values(array_unique(array_column($records, 'ipv6')));
        if (empty($dnsAddrs)) {
            return self::result('danger', 'DNS 漂移', "{$domain} 无 AAAA 记录——域名未指向本机，访问会失败", 'ddns');
        }

        $local = self::localIPv6();
        if (empty($local)) {
            return self::result('warn', 'DNS 漂移', "{$domain} 指向 " . implode(', ', $dnsAddrs) . "，但无法获取本机 IPv6 用于比对");
        }
        $matches = array_intersect($dnsAddrs, $local);
        if ($matches) {
            return self::result('ok', 'DNS 漂移', "{$domain} 已指向本机当前 IPv6（" . implode(', ', array_slice(array_values($matches), 0, 2)) . "）");
        }
        return self::result('danger', 'DNS 漂移', "{$domain} 指向 " . implode(', ', $dnsAddrs) . "，与本机当前 " . implode(', ', $local) . " 不一致——域名已失效，需运行 DDNS 更新", 'ddns');
    }

    private static function localIPv6()
    {
        $addrs = [];
        if (self::isWindows()) {
            $out = self::runCmd('ipconfig /all');
        } else {
            $out = self::runCmd('ip -6 addr show');
        }
        foreach ($out as $line) {
            $m = [];
            if (preg_match('/inet6\s+([0-9a-f:]+)\//i', $line, $m) || preg_match('/IPv6.*?:\s+([0-9a-f:]+)/i', $line, $m)) {
                $addr = $m[1];
                $lower = strtolower($addr);
                if ($lower === '::1') continue;
                if (str_starts_with($lower, 'fe80')) continue; // 链路本地
                if (str_starts_with($lower, 'fc') || str_starts_with($lower, 'fd')) continue; // ULA
                $addrs[] = $addr;
            }
        }
        return array_values(array_unique($addrs));
    }

    // ================= 外联连接 =================
    private static function checkOutbound()
    {
        if (self::isWindows()) {
            $out = self::runCmd('netstat -ano -p tcp');
        } else {
            $out = self::runCmd('ss -tn');
            if (empty($out)) $out = self::runCmd('netstat -tn');
        }
        if (empty($out)) return self::result('warn', '外联连接', '无法读取（exec 被禁用）');

        $remotes = [];
        foreach ($out as $line) {
            $line = trim(preg_replace('/\s+/', ' ', $line));
            if (stripos($line, 'ESTABLISHED') === false) continue;
            if (preg_match_all('/([0-9a-fA-F:.%*]+):(\d{1,5})/', $line, $m) && count($m[1]) >= 2) {
                $remote = trim($m[1][1], '[]'); // 第二个 token 是远端地址
                $lower = strtolower($remote);
                if (str_starts_with($remote, '127.')) continue;
                if ($lower === '::1') continue;
                if (str_starts_with($lower, 'fe80')) continue;
                // 常见本地网段忽略
                if (preg_match('/^(10\.|192\.168\.|172\.(1[6-9]|2[0-9]|3[0-1])\.)/', $remote)) continue;
                $remotes[$remote] = ($remotes[$remote] ?? 0) + 1;
            }
        }

        if (empty($remotes)) {
            return self::result('ok', '外联连接', '未发现对外部的活跃 TCP 连接');
        }
        arsort($remotes);
        $str = '';
        foreach (array_slice($remotes, 0, 8, true) as $ip => $n) {
            $str .= "{$ip}({$n}) ";
        }
        return self::result('warn', '外联连接', '存在对外部活跃连接: ' . trim($str) . '（若出现陌生地址，请检查对应进程）');
    }

    // ================= 敏感凭据 =================
    private static function checkSecrets()
    {
        $issues = [];

        $ddns = DATA_DIR . '/ddns_config.json';
        if (is_file($ddns)) {
            $cfg = json_decode(file_get_contents($ddns), true) ?? [];
            if (!empty($cfg['access_key_id']) && !empty($cfg['access_key_secret'])) {
                $issues[] = 'data/ddns_config.json 内含阿里云 AccessKey——确认未上传网盘/未随备份泄露，且 data/ 已在 .gitignore 中';
            }
        }

        $patterns = [
            '/access_key_id\s*=\s*["\'][^"\']{8,}["\']/i',
            '/access_key_secret\s*=\s*["\'][^"\']{8,}["\']/i',
            '/sk-[A-Za-z0-9]{10,}/',
            '/AKIA[0-9A-Z]{16}/',
        ];
        $count = 0;
        $examples = [];
        foreach ([APP_DIR, WWW_DIR, ROOT_DIR . '/scripts'] as $dir) {
            if (!is_dir($dir)) continue;
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
            foreach ($it as $file) {
                $f = $file->getPathname();
                $rel = str_replace('\\', '/', $f);
                if (str_contains($rel, '/static/') || str_contains($rel, '/fonts/')) continue;
                if (!preg_match('/\.(php|js|json|md|txt)$/i', $f)) continue;
                $content = @file_get_contents($f, false, null, 0, 1024 * 1024);
                if ($content === false) continue;
                foreach ($patterns as $p) {
                    if (preg_match_all($p, $content, $m)) {
                        $count += count($m[0]);
                        if (count($examples) < 3) $examples[] = basename($f);
                    }
                }
            }
        }

        if ($count > 0) {
            $issues[] = "源码中发现 {$count} 处疑似硬编码凭据（如 " . implode(', ', $examples) . "）——请改为环境变量或外部配置";
        }
        if (empty($issues)) {
            return self::result('ok', '敏感凭据', '未发现硬编码凭据，AccessKey 存放正常');
        }
        return self::result('warn', '敏感凭据', implode('；', $issues));
    }

    // ================= 上传目录 =================
    private static function checkUploads()
    {
        $uploadDir = DATA_DIR . '/uploads';
        if (!is_dir($uploadDir)) {
            return self::result('ok', '上传目录', '暂无上传文件');
        }
        $dangerExts = ['php', 'php3', 'php4', 'php5', 'phtml', 'phar', 'pht', 'shtml', 'sh', 'exe', 'bat', 'cmd', 'ps1', 'jar', 'py'];
        $found = [];
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($uploadDir, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $file) {
            if ($file->isDir()) continue;
            $ext = strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION));
            if (in_array($ext, $dangerExts, true)) $found[] = $file->getFilename();
        }
        if ($found) {
            return self::result('danger', '上传目录', '发现可执行/危险文件: ' . implode(', ', array_slice($found, 0, 10)) . '（应删除，防止被当作脚本执行）');
        }
        return self::result('ok', '上传目录', '无危险文件');
    }

    // ================= 登录爆破迹象 =================
    private static function checkBruteForce()
    {
        $file = DATA_DIR . '/login_attempts.json';
        if (!is_file($file)) {
            return self::result('ok', '登录爆破', '无登录失败记录');
        }
        $data = json_decode(file_get_contents($file), true) ?? [];
        $ips = count($data);
        if ($ips >= 10) {
            return self::result('danger', '登录爆破', "近期有 {$ips} 个 IP 触发登录失败——疑似正在被爆破，建议立即更换强密码", 'password');
        }
        if ($ips >= 3) {
            return self::result('warn', '登录爆破', "近期有 {$ips} 个 IP 触发登录失败，留意即可");
        }
        return self::result('ok', '登录爆破', '登录失败记录正常');
    }

    // ================= HTTPS =================
    private static function checkHttps()
    {
        $caddy = file_exists(ROOT_DIR . '/bin/caddy.exe') || file_exists(ROOT_DIR . '/bin/caddy');
        $hasDdns = is_file(DATA_DIR . '/ddns_config.json');
        if ($caddy && $hasDdns) {
            return self::result('ok', 'HTTPS', 'Caddy 已就位 + DDNS 已配置，HTTPS 模式可用（443/80 放行后生效）');
        }
        if (!$caddy) {
            return self::result('warn', 'HTTPS', '未安装 Caddy——建议启用 HTTPS（通话/摄像头/麦克风需要安全上下文）', 'https');
        }
        return self::result('warn', 'HTTPS', 'Caddy 已就位但未配置 DDNS，HTTPS 模式未启用', 'https');
    }

    // ================= 文件权限 =================
    private static function checkFilePerms()
    {
        if (self::isWindows()) {
            return self::result('ok', '文件权限', 'Windows 使用 ACL 权限模型，跳过此检查');
        }
        $risky = [];
        foreach (['config.json', 'ddns_config.json', 'login_attempts.json', 'ratelimit.json'] as $f) {
            $path = DATA_DIR . '/' . $f;
            if (is_file($path)) {
                $perm = fileperms($path) & 0777;
                if (($perm & 0044) !== 0) $risky[] = "{$f} ({$perm})";
            }
        }
        if ($risky) {
            return self::result('warn', '文件权限', '敏感文件对他人可读: ' . implode(', ', $risky) . '（建议 chmod 600）');
        }
        return self::result('ok', '文件权限', '敏感文件权限正常');
    }

    // ================= OS 级巡检 =================
    // 检测用户是否跑过桌面/服务器巡检脚本,结果存档在 data/audit_last.json
    private static function checkOsAudit()
    {
        $auditFile = DATA_DIR . '/audit_last.json';
        if (!is_file($auditFile)) {
            return self::result('warn', 'OS 级巡检', '尚未运行巡检脚本。Windows:桌面脚本或 scripts\\inspect.ps1;Linux:scripts/inspect.sh');
        }
        $data = json_decode(file_get_contents($auditFile), true);
        if (!$data) {
            return self::result('warn', 'OS 级巡检', '巡检结果文件损坏,请重新运行');
        }
        $when = $data['ran_at'] ?? '未知时间';
        $findings = (int)($data['findings'] ?? 0);
        $status = ($data['status'] ?? '') === 'clean' ? 'ok' : 'warn';
        $detail = "上次巡检:{$when} · 发现 {$findings} 项";
        if ($findings === 0) {
            $detail .= ' · 系统干净';
        } else {
            $detail .= ' · 建议查看巡检报告';
        }
        return self::result($status, 'OS 级巡检', $detail);
    }
}