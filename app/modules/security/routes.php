<?php
// 安全巡检模块路由

require_once __DIR__ . '/lib/SecurityCheck.php';

// ===== 巡检仪表盘 =====
Router::get('/admin/security', function () {
    Auth::requireLogin();
    $checks = SecurityCheck::run();
    $summary = SecurityCheck::summary($checks);
    Template::setLayout('admin');
    Template::render('security/index', [
        'title' => '安全巡检',
        'checks' => $checks,
        'summary' => $summary,
        'checked_at' => date('Y-m-d H:i:s'),
    ]);
});

// 巡检脚本上报结果(供 scripts/inspect.ps1 / inspect.sh 调用)
// 挂在 /admin 之外:admin 中间件会拦截所有 /admin 路径的未登录请求。
// 本地 CLI 工具专用:仅允许回环地址调用。
Router::post('/audit-report', function () {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
        http_response_code(403);
        echo 'forbidden';
        return;
    }
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    $findings = (int)($input['findings'] ?? 0);
    $status = ($findings === 0) ? 'clean' : 'issues';
    $data = [
        'ran_at' => date('Y-m-d H:i:s'),
        'findings' => $findings,
        'status' => $status,
        'report' => $input['report'] ?? '',
    ];
    Storage::json('audit_last', $data);
    Response::json(['success' => true, 'status' => $status]);
});

// ===== 一键动作 =====
Router::post('/admin/security/actions', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $action = Request::post('action', '');

    switch ($action) {
        case 'enable_headers':
            Config::set('security.headers.enabled', true);
            Config::save();
            Session::flash('success', '安全响应头已开启');
            break;

        case 'disable_headers':
            Config::set('security.headers.enabled', false);
            Config::save();
            Session::flash('success', '安全响应头已关闭');
            break;

        case 'rotate_token':
            Config::set('api.token', bin2hex(random_bytes(32)));
            Config::save();
            Session::flash('success', 'API Token 已重新生成（旧 Token 立即失效）');
            break;

        case 'gitignore':
            $gi = ROOT_DIR . '/.gitignore';
            $lines = is_file($gi) ? file($gi, FILE_IGNORE_NEW_LINES) : [];
            $need = ['data/', '*.log', 'server/'];
            $added = [];
            foreach ($need as $entry) {
                if (!in_array($entry, $lines, true)) {
                    $lines[] = $entry;
                    $added[] = $entry;
                }
            }
            file_put_contents($gi, implode("\n", $lines) . "\n");
            Session::flash('success', $added ? '.gitignore 已更新，新增排除: ' . implode(', ', $added) : '.gitignore 已包含 data/，无需修改');
            break;

        case 'firewall':
            if (SecurityCheck::isWindows()) {
                Session::flash('error', 'Windows 防火墙配置需要管理员权限，请在管理员 PowerShell 中执行: scripts\\firewall_rules.ps1');
            } else {
                Session::flash('error', '请以 root 执行: scripts/firewall_rules.sh（或启用 ufw）');
            }
            break;

        case 'password':
            Response::redirect('/admin/settings');
            return;

        default:
            Session::flash('error', '未知操作');
    }

    Response::redirect('/admin/security');
});