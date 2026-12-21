<?php
/**
 * 学习模块
 *
 * 在线阅读经典文集。每本书的自包含阅读站存放在 data/reading/{slug}/ui/ 下,
 * 由 PHP 路由提供静态文件服务,全屏打开,站内相对链接自动解析到同目录。
 */

Router::get('/reading', function() {
    $items = Storage::json('reading/items');
    if (!is_array($items)) $items = [];

    $readingDir = DATA_DIR . '/reading';
    foreach ($items as &$item) {
        $dir = $readingDir . '/' . ($item['slug'] ?? '');
        $indexFile = $dir . '/ui/index.html';
        $item['exists'] = is_file($indexFile);
        if ($item['exists']) {
            // 正文篇数:ui 根目录 + 子目录(supplement_html 等)
            $count = max(0, count(glob($dir . '/ui/*.html')) - 1);
            $count += count(glob($dir . '/ui/*/*.html'));
            $item['file_count'] = $count;
        } else {
            $item['file_count'] = 0;
        }
    }
    unset($item);

    Template::render('reading/list', [
        'title' => '学习',
        'items' => $items,
    ]);
});

/**
 * 阅读入口:直接全屏跳转到自包含阅读站。
 * 阅读站自带侧边目录与工具栏,不再套 iframe。
 */
Router::get('/reading/view/([a-zA-Z0-9_-]+)', function($slug) {
    $items = Storage::json('reading/items');
    $meta = null;
    if (is_array($items)) {
        foreach ($items as $item) {
            if (($item['slug'] ?? '') === $slug) {
                $meta = $item;
                break;
            }
        }
    }

    $indexFile = DATA_DIR . '/reading/' . $slug . '/ui/index.html';
    if (!$meta || !is_file($indexFile)) {
        http_response_code(404);
        Template::render('404', ['title' => '文集不存在']);
        return;
    }

    header('Location: /reading/raw/' . rawurlencode($slug) . '/ui/index.html', true, 302);
    exit;
});

/**
 * 静态文件服务:为阅读站内的相对链接提供资源
 * 路径:/reading/raw/{slug}/{relative_path}
 */
Router::get('/reading/raw/([a-zA-Z0-9_-]+)/(.+)', function($slug, $path) {
    $path = urldecode($path);
    $baseDir = realpath(DATA_DIR . '/reading/' . $slug);
    if ($baseDir === false || !is_dir($baseDir)) {
        http_response_code(404);
        echo '文集不存在';
        exit;
    }

    // 安全:确保请求路径在 baseDir 内
    $requested = $baseDir . '/' . $path;
    $realPath = realpath($requested);
    if ($realPath === false || (strpos($realPath, $baseDir . DIRECTORY_SEPARATOR) !== 0 && $realPath !== $baseDir)) {
        http_response_code(404);
        echo '文件不存在';
        exit;
    }

    if (!is_file($realPath)) {
        http_response_code(404);
        echo '文件不存在';
        exit;
    }

    // 根据扩展名设置 Content-Type
    $ext = strtolower(pathinfo($realPath, PATHINFO_EXTENSION));
    $mimeTypes = [
        'html' => 'text/html; charset=utf-8',
        'htm'  => 'text/html; charset=utf-8',
        'css'  => 'text/css; charset=utf-8',
        'js'   => 'application/javascript; charset=utf-8',
        'json' => 'application/json; charset=utf-8',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf',
        'txt'  => 'text/plain; charset=utf-8',
    ];
    $mime = $mimeTypes[$ext] ?? 'application/octet-stream';

    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($realPath));
    header('Cache-Control: public, max-age=86400');
    readfile($realPath);
    exit;
});
