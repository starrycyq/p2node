<?php

if (!defined('ROOT_DIR')) {
    define('ROOT_DIR', dirname(__DIR__));
}

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// 禁止直接访问 data 目录
if (strpos($uri, '/data/') === 0) {
    http_response_code(403);
    exit;
}

$staticDirs = [
    '/themes/' => ROOT_DIR . '/app/themes/',
    '/modules/' => ROOT_DIR . '/app/modules/',
    '/static/' => ROOT_DIR . '/app/static/',
];

foreach ($staticDirs as $prefix => $baseDir) {
    if (strpos($uri, $prefix) === 0) {
        $filePath = $baseDir . urldecode(substr($uri, strlen($prefix)));
        $filePath = str_replace('/', DIRECTORY_SEPARATOR, $filePath);
        $realBase = realpath($baseDir);
        $realPath = realpath($filePath);
        if ($realPath !== false && $realBase !== false && (strpos($realPath, $realBase . DIRECTORY_SEPARATOR) === 0 || $realPath === $realBase) && is_file($realPath)) {
            $ext = pathinfo($realPath, PATHINFO_EXTENSION);
            // 只允许静态资源文件，禁止 PHP 等可执行文件
            $allowedExts = ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'ico', 'woff', 'woff2', 'ttf', 'eot', 'html'];
            if (!in_array(strtolower($ext), $allowedExts, true)) {
                http_response_code(403);
                exit;
            }
            $mimeTypes = [
                'css' => 'text/css',
                'js' => 'application/javascript',
                'png' => 'image/png',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'gif' => 'image/gif',
                'svg' => 'image/svg+xml',
                'ico' => 'image/x-icon',
                'woff' => 'font/woff',
                'woff2' => 'font/woff2',
                'ttf' => 'font/ttf',
                'eot' => 'application/vnd.ms-fontobject',
                'html' => 'text/html; charset=utf-8',
            ];
            $mime = $mimeTypes[$ext] ?? 'application/octet-stream';

            // ETag 条件请求：避免重复传输
            $etag = '"' . dechex(filemtime($realPath)) . '-' . dechex(filesize($realPath)) . '"';
            $inm = $_SERVER['HTTP_IF_NONE_MATCH'] ?? '';
            if ($inm && $inm === $etag) {
                http_response_code(304);
                return true;
            }

            // 文本类资源 gzip 压缩（图片/字体已经是压缩格式，不再 gzip）
            $textExts = ['css', 'js', 'svg'];
            if (in_array(strtolower($ext), $textExts, true)
                && extension_loaded('zlib')
                && strpos($_SERVER['HTTP_ACCEPT_ENCODING'] ?? '', 'gzip') !== false
                && !ob_get_level()) {
                ob_start('ob_gzhandler');
            }

            header('Content-Type: ' . $mime);
            // 静态资源:CDN/浏览器缓存 1 天 + ETag 条件请求
            // 文件修改后 ETag 变化,缓存自动失效;?v= 参数变更也会绕过缓存
            header('Cache-Control: public, max-age=86400, immutable');
            header('ETag: ' . $etag);
            readfile($realPath);
            return true;
        }
    }
}

require_once __DIR__ . '/index.php';
