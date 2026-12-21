<?php
/**
 * 阿里云 DDNS 动态解析脚本
 *
 * 使用方法：
 * 1. 在阿里云获取 AccessKey ID 和 Secret（https://ram.console.aliyun.com/manage/ak）
 * 2. 配置凭证（二选一）:
 *    a) 环境变量（推荐，安全）:
 *       - ALIYUN_ACCESS_KEY_ID      AccessKey ID
 *       - ALIYUN_ACCESS_KEY_SECRET  AccessKey Secret
 *       - DDNS_DOMAIN               主域名，如 example.com
 *       - DDNS_RR_LIST              子域名列表，逗号分隔，默认 "@,www"
 *    b) 配置文件 data/ddns_config.json（方便，已被 .gitignore 排除）:
 *       {
 *         "access_key_id": "LTAI...",
 *         "access_key_secret": "...",
 *         "domain": "example.com",
 *         "rr_list": ["@", "www"]
 *       }
 * 3. 运行 install_ddns_task.bat 安装定时任务（每 5 分钟执行一次）
 */

// ===== 配置加载：先读环境变量，缺失则回退到 data/ddns_config.json =====
$config = [
    'access_key_id'     => getenv('ALIYUN_ACCESS_KEY_ID') ?: '',
    'access_key_secret' => getenv('ALIYUN_ACCESS_KEY_SECRET') ?: '',
    'domain'            => getenv('DDNS_DOMAIN') ?: '',
    'rr_list'           => array_filter(array_map('trim', explode(',', getenv('DDNS_RR_LIST') ?: '@,www'))),
    'record_type'       => 'AAAA',
];

// 环境变量缺失时回退到配置文件
if (empty($config['access_key_id']) || empty($config['domain'])) {
    $configFile = dirname(__DIR__) . '/data/ddns_config.json';
    if (file_exists($configFile)) {
        $fileConfig = json_decode(file_get_contents($configFile), true);
        if (is_array($fileConfig)) {
            $config['access_key_id']     = $config['access_key_id']     ?: ($fileConfig['access_key_id'] ?? '');
            $config['access_key_secret'] = $config['access_key_secret'] ?: ($fileConfig['access_key_secret'] ?? '');
            $config['domain']            = $config['domain']            ?: ($fileConfig['domain'] ?? '');
            if (empty($config['rr_list']) && !empty($fileConfig['rr_list'])) {
                $config['rr_list'] = $fileConfig['rr_list'];
            }
        }
    }
}

if (empty($config['access_key_id']) || empty($config['access_key_secret'])) {
    echo "错误：未找到阿里云 AccessKey 配置\n";
    echo "请通过环境变量 ALIYUN_ACCESS_KEY_ID / ALIYUN_ACCESS_KEY_SECRET 设置，\n";
    echo "或创建配置文件 data/ddns_config.json（参考 scripts/ddns_aliyun.php 头部注释）\n";
    exit(1);
}
if (empty($config['domain'])) {
    echo "错误：未找到域名配置\n";
    echo "请通过环境变量 DDNS_DOMAIN 设置，或在 data/ddns_config.json 中配置 domain 字段\n";
    exit(1);
}

// ===== 获取当前 IPv6 =====
function getIPv6() {
    $output = [];
    if (PHP_OS_FAMILY === 'Windows') {
        exec('ipconfig', $output);
        $fullText = implode("\n", $output);
        preg_match_all('/([0-9a-f]{1,4}(:[0-9a-f]{1,4}){7})/i', $fullText, $matches);
        if (!empty($matches[1])) {
            foreach ($matches[1] as $ip) {
                if (strpos($ip, 'fd') !== 0 && strpos($ip, 'fe') !== 0) {
                    return $ip;
                }
            }
        }
    } else {
        exec('ip -6 addr show scope global 2>/dev/null | grep inet6', $output);
        foreach ($output as $line) {
            preg_match('/inet6\s+([0-9a-f:]+)/i', $line, $matches);
            if ($matches) return $matches[1];
        }
    }
    return null;
}

// ===== 阿里云 API 签名 =====
function signRequest($params, $accessKeySecret) {
    $sorted = $params;
    ksort($sorted);
    $canonicalized = '';
    foreach ($sorted as $k => $v) {
        $canonicalized .= '&' . rawurlencode($k) . '=' . rawurlencode($v);
    }
    $stringToSign = 'GET&' . rawurlencode('/') . '&' . rawurlencode(substr($canonicalized, 1));
    return base64_encode(hash_hmac('sha1', $stringToSign, $accessKeySecret . '&', true));
}

// ===== 调用阿里云 API =====
function aliyunRequest($config, $action, $params = []) {
    $commonParams = [
        'Format'           => 'JSON',
        'Version'          => '2015-01-09',
        'AccessKeyId'      => $config['access_key_id'],
        'SignatureMethod'  => 'HMAC-SHA1',
        'Timestamp'        => gmdate('Y-m-d\TH:i:s\Z'),
        'SignatureVersion' => '1.0',
        'SignatureNonce'   => uniqid(),
        'Action'           => $action,
    ];
    
    $allParams = array_merge($commonParams, $params);
    $allParams['Signature'] = signRequest($allParams, $config['access_key_secret']);
    
    $url = 'https://alidns.aliyuncs.com/?' . http_build_query($allParams);
    
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => false,
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($response, true);
}

// ===== 主流程 =====
$ipv6 = getIPv6();
if (!$ipv6) {
    echo "获取 IPv6 失败\n";
    exit(1);
}

echo "当前 IPv6: $ipv6\n";

// 读取上次记录的 IP（避免重复更新）
$lastIpFile = __DIR__ . '/ddns_last_ip.txt';
$lastIp = file_exists($lastIpFile) ? trim(file_get_contents($lastIpFile)) : '';

if ($lastIp === $ipv6) {
    echo "IP 未变化，跳过更新\n";
    exit(0);
}

foreach ($config['rr_list'] as $rr) {
    echo "--- 处理 $rr.{$config['domain']} ---\n";

    $result = aliyunRequest($config, 'DescribeSubDomainRecords', [
        'SubDomain' => $rr . '.' . $config['domain'],
        'Type'      => $config['record_type'],
    ]);

    if (!isset($result['DomainRecords']['Record'])) {
        echo "查询记录失败: " . ($result['Message'] ?? json_encode($result)) . "\n";
        continue;
    }

    $records = $result['DomainRecords']['Record'];
    $recordId = null;

    foreach ($records as $record) {
        if ($record['RR'] === $rr && $record['Type'] === $config['record_type']) {
            $recordId = $record['RecordId'];
            break;
        }
    }

    if ($recordId) {
        $updateResult = aliyunRequest($config, 'UpdateDomainRecord', [
            'RecordId' => $recordId,
            'RR'       => $rr,
            'Type'     => $config['record_type'],
            'Value'    => $ipv6,
            'TTL'      => '600',
        ]);

        if (isset($updateResult['RecordId'])) {
            echo "  $rr -> 更新成功！\n";
        } else {
            echo "  $rr -> 更新失败: " . ($updateResult['Message'] ?? '未知错误') . "\n";
        }
    } else {
        $addResult = aliyunRequest($config, 'AddDomainRecord', [
            'DomainName' => $config['domain'],
            'RR'         => $rr,
            'Type'       => $config['record_type'],
            'Value'      => $ipv6,
            'TTL'        => '600',
        ]);

        if (isset($addResult['RecordId'])) {
            echo "  $rr -> 创建成功！\n";
        } else {
            echo "  $rr -> 创建失败: " . ($addResult['Message'] ?? '未知错误') . "\n";
        }
    }
}

file_put_contents($lastIpFile, $ipv6);
