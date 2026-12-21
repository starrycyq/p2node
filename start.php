<?php
// P2Node 启动脚本 — PHP 内置服务器 + OPcache
//
// Usage:
//   php start.php              # default port 8888, host 0.0.0.0
//   php start.php 9000         # custom port
//   php start.php 8888 [::]    # custom host (0.0.0.0 / [::] / 127.0.0.1)
//
// Windows: start.bat 会同时启动 IPv4 (0.0.0.0) + IPv6 ([::]) 两个进程

$port = $argv[1] ?? 8888;
$host = $argv[2] ?? '0.0.0.0';
$root = __DIR__;
$router = "$root/www/router.php";

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Please run from command line.\n");
    exit(1);
}

if (PHP_VERSION_ID < 80000) {
    fwrite(STDERR, "Require PHP 8.0+, current: " . PHP_VERSION . "\n");
    exit(1);
}

// 检查端口是否被占用(用 127.0.0.1 探测,host 不一定是 127.0.0.1)
$probeHost = ($host === '[::]') ? '[::1]' : '127.0.0.1';
$probe = @fsockopen($probeHost, $port, $errno, $errstr, 1);
if ($probe) {
    fclose($probe);
    fwrite(STDERR, "Error: port $port is already in use.\n");
    fwrite(STDERR, "Try another: php start.php " . ($port + 1) . "\n");
    exit(1);
}

$opcacheLoaded = function_exists('opcache_get_status') && @opcache_get_status(false);
$sqliteLoaded = extension_loaded('pdo_sqlite');

// 检查 opcache 扩展文件是否存在（未在 php.ini 启用时也能通过 -d 加载）
$extDir = ini_get('extension_dir') ?: dirname(PHP_BINARY) . '/ext';
$opcacheDll = $extDir . '/php_opcache.dll';
$opcacheSo = $extDir . '/opcache.so';
$opcacheExtPath = '';
if (PHP_OS_FAMILY === 'Windows' && file_exists($opcacheDll)) {
    $opcacheExtPath = $opcacheDll;
} elseif (file_exists($opcacheSo)) {
    $opcacheExtPath = $opcacheSo;
}

echo "================================================================\n";
echo " P2Node Personal Server\n";
echo "================================================================\n";
echo " PHP:        " . PHP_VERSION . "\n";
echo " Binding:    {$host}:{$port}  (0.0.0.0=all IPv4, [::]=all IPv6)\n";
echo " Access:     http://localhost:{$port}\n";
echo " Doc root:   {$root}/www\n";
echo " OPcache:    " . ($opcacheLoaded ? 'enabled' : ($opcacheExtPath ? 'will be loaded via -d' : 'NOT available')) . "\n";
echo " SQLite:     " . ($sqliteLoaded ? 'enabled' : 'NOT enabled') . "\n";
echo "================================================================\n";
echo " Press Ctrl+C to stop\n";
echo " Tip: 浏览器请访问 http://localhost:{$port} (不要用 {$host} 直接访问)\n\n";

// 启动 PHP 内置服务器
$args = [
    escapeshellarg(PHP_BINARY),
];

// 安全加固：不暴露 PHP 版本（expose_php 属 PHP_INI_SYSTEM，无法在运行时关闭，必须启动参数指定）
$args[] = '-d expose_php=0';

// 如果 OPcache 未在 php.ini 启用，但扩展文件存在，则通过 -d 强制加载
if (!$opcacheLoaded && $opcacheExtPath) {
    $args[] = '-d zend_extension=' . escapeshellarg($opcacheExtPath);
    $args[] = '-d opcache.enable=1';
    $args[] = '-d opcache.enable_cli=1';
    $args[] = '-d opcache.memory_consumption=64';
    $args[] = '-d opcache.max_accelerated_files=4000';
    $args[] = '-d opcache.revalidate_freq=0';
} elseif ($opcacheLoaded) {
    // 已加载，仅补齐 cli 参数
    $args[] = '-d opcache.enable_cli=1';
}

$args[] = '-S';
$args[] = escapeshellarg("$host:$port");
$args[] = '-t';
$args[] = escapeshellarg("$root/www");
$args[] = escapeshellarg($router);

$cmd = implode(' ', $args);
passthru($cmd);
