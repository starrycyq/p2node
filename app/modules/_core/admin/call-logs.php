<?php
// 通话记录管理 — 读取 data/call_logs.json(Node.js 信令服务写入)

Router::get('/admin/call-logs', function () {
    Auth::requireLogin();

    $logsFile = DATA_DIR . '/call_logs.json';
    $logs = [];
    if (file_exists($logsFile)) {
        $raw = file_get_contents($logsFile);
        $logs = json_decode($raw, true) ?: [];
    }
    // 倒序:最新的在前
    $logs = array_reverse($logs);

    Template::render('admin/call-logs', [
        'title' => '通话记录',
        'logs' => $logs,
    ]);
});

Router::post('/admin/call-logs/clear', function () {
    Auth::requireLogin();
    $logsFile = DATA_DIR . '/call_logs.json';
    file_put_contents($logsFile, '[]');
    Session::setFlash('success', '通话记录已清空');
    header('Location: /admin/call-logs');
    exit;
});
