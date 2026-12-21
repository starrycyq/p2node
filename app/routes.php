<?php
// 全局路由钩子文件
//
// 框架核心路由由各模块自行注册(app/modules/_core/),
// 本文件保留作为全局级别钩子入口。
//
// 如需添加自定义路由,请优先考虑新建独立模块(app/modules/{name}/),
// 在该模块的 routes.php 中注册,而不是修改本文件。

// ===== PWA(站点级基础设施,与具体模块无关) =====
// manifest.json 与 sw.js 必须挂在根 scope,浏览器才认。
// 局域网 http:// 访问时浏览器会静默忽略 SW 注册(要求 HTTPS),不影响页面功能。

Router::get('/manifest.json', function () {
    header('Content-Type: application/manifest+json; charset=utf-8');
    header('Cache-Control: public, max-age=3600');
    $site = Config::get('site', []);
    echo json_encode([
        'name' => $site['name'] ?? 'P2Node',
        'short_name' => mb_substr($site['name'] ?? 'P2Node', 0, 12),
        'description' => $site['description'] ?? '',
        'start_url' => '/',
        'scope' => '/',
        'display' => 'standalone',
        'background_color' => '#ffffff',
        'theme_color' => Config::get('theme.primary_color', '#6366f1'),
        'icons' => [
            ['src' => '/static/icons/p2node-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => '/static/icons/p2node-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any maskable'],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
});

Router::get('/sw.js', function () {
    header('Content-Type: application/javascript; charset=utf-8');
    header('Cache-Control: no-cache');
    readfile(APP_DIR . '/static/sw.js');
});
