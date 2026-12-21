<?php

require_once __DIR__ . '/../app/core/App.php';

Config::load();
ModuleManager::discover();

// 运行时加固：非调试模式关闭错误回显（避免泄露路径/堆栈），并移除 PHP 版本头
if (!Config::get('site.debug', false)) {
    @ini_set('display_errors', '0');
}
@header_remove('X-Powered-By');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if (!Config::get('admin.installed')) {
    require_once APP_DIR . '/modules/_core/admin/routes.php';
    if ($uri !== '/install') {
        Response::redirect('/install');
    }
    Router::dispatch();
    return;
}

require_once APP_DIR . '/routes/api.php';
require_once APP_DIR . '/routes.php'; // 全局路由钩子(PWA 等站点级路由)

ModuleManager::loadAll();

// 可选安全响应头（后台安全模块一键开启）
if (Config::get('security.headers.enabled', false)) {
    header('X-Frame-Options: DENY');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    if (Config::get('security.headers.hsts', false)) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

Router::dispatch();
