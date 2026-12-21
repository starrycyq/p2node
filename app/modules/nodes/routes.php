<?php
// 节点网络路由
//
// 数据模型:
//   nodes/profile.json  —— 我的节点公告(名称/地址/描述),供其他站点拉取
//   nodes/follows.json  —— 我订阅的其他节点(content_type 自动获得 CRUD API + 后台管理)
//
// 发现机制是拉取式:我的服务器定期/按需去拉取各节点的 /nodes.json,
// 聚合成本地快照渲染关系图。节点下线不影响我的数据,只是显示"已下线"。

Router::get('/network', function () {
    $follows = Storage::json('nodes/follows');
    usort($follows, fn($a, $b) => ($a['order'] ?? 0) <=> ($b['order'] ?? 0));

    $profile = Storage::json('nodes/profile');
    $snapshot = Storage::json('nodes/snapshot');

    // 拉取各节点的公告,聚合成本地快照(拉取式发现,节点下线不影响我)
    $nodes = [];
    foreach ($follows as $follow) {
        $url = rtrim($follow['url'] ?? '', '/');
        if ($url === '') continue;
        $target = $url . '/nodes.json';
        $entry = [
            'name' => $follow['name'] ?? '',
            'url' => $url,
            'description' => $follow['description'] ?? '',
            'theme' => $follow['theme'] ?? '',
            'online' => false,
            'followers' => [],
        ];
        $raw = @file_get_contents($target, false, stream_context_create([
            'http' => ['timeout' => 4, 'user_agent' => 'P2Node-NodeDiscovery/1.0'],
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]));
        if ($raw !== false) {
            $data = json_decode($raw, true);
            if (is_array($data)) {
                $entry['online'] = true;
                $entry['followers'] = $data['follows'] ?? [];
                $entry['site'] = $data['profile'] ?? [];
            }
        } elseif (isset($snapshot[$target])) {
            // 拉取失败但有历史快照:沿用上次数据,标记为离线
            $entry['online'] = false;
            $entry['followers'] = $snapshot[$target]['followers'] ?? [];
            $entry['site'] = $snapshot[$target]['site'] ?? [];
        }
        $nodes[] = $entry;
        $snapshot[$target] = [
            'followers' => $entry['followers'],
            'site' => $entry['site'],
            'fetched_at' => date('c'),
        ];
    }
    Storage::json('nodes/snapshot', $snapshot);

    Template::render('network', [
        'title' => '节点网络',
        'profile' => $profile,
        'follows' => $follows,
        'nodes' => $nodes,
        'announce' => Config::get('modules.nodes.settings.public_announce', true),
    ]);
});

// 节点公告:公开 JSON,供其他 P2Node 站点拉取(发现机制的握手文件)
Router::get('/nodes.json', function () {
    if (!Config::get('modules.nodes.settings.public_announce', true)) {
        http_response_code(404);
        echo '{}';
        return;
    }
    header('Content-Type: application/json; charset=utf-8');
    header('Access-Control-Allow-Origin: *');
    header('Cache-Control: public, max-age=60');
    echo json_encode([
        'profile' => Storage::json('nodes/profile'),
        'follows' => Storage::json('nodes/follows'),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
});

// ===== 后台:订阅管理(模块自治,不动核心 admin) =====
Router::get('/admin/nodes', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('nodes/follows-list', [
        'title' => '节点订阅',
        'items' => Storage::json('nodes/follows'),
    ]);
});

Router::get('/admin/nodes/create', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('nodes/follows-edit', ['title' => '添加节点', 'item' => null]);
});

Router::post('/admin/nodes/create', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $name = trim(Request::post('name', ''));
    $url = rtrim(trim(Request::post('url', '')), '/');
    $description = trim(Request::post('description', ''));
    $theme = trim(Request::post('theme', ''));
    $order = (int) Request::post('order', 0);

    if ($name === '' || $url === '') {
        Session::flash('error', '名称和地址不能为空');
        Response::redirect('/admin/nodes/create');
    }
    if (!preg_match('#^https?://#i', $url)) {
        Session::flash('error', '地址必须以 http:// 或 https:// 开头');
        Response::redirect('/admin/nodes/create');
    }
    $follows = Storage::json('nodes/follows');
    $follows[] = [
        'id' => $nextId = max(array_column($follows, 'id'), 0) + 1,
        'name' => $name,
        'url' => $url,
        'description' => $description,
        'theme' => $theme,
        'order' => $order,
    ];
    Storage::json('nodes/follows', $follows);
    Session::flash('success', "已订阅 {$name}");
    Response::redirect('/admin/nodes');
});

Router::post('/admin/nodes/delete', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $id = (int) Request::post('id', 0);
    $follows = Storage::json('nodes/follows');
    $follows = array_values(array_filter($follows, fn($f) => (int) ($f['id'] ?? 0) !== $id));
    Storage::json('nodes/follows', $follows);
    Session::flash('success', '已取消订阅');
    Response::redirect('/admin/nodes');
});

// 后台:编辑我的节点公告
Router::get('/admin/nodes/profile', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('nodes/profile-edit', [
        'title' => '节点公告',
        'profile' => Storage::json('nodes/profile'),
        'announce' => Config::get('modules.nodes.settings.public_announce', true),
    ]);
});

Router::post('/admin/nodes/profile', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $name = trim(Request::post('name', ''));
    $url = rtrim(trim(Request::post('url', '')), '/');
    $description = trim(Request::post('description', ''));
    $theme = trim(Request::post('theme', ''));
    $announce = (string) Request::post('announce', '1') === '1';

    if ($name === '' || $url === '') {
        Session::flash('error', '名称和地址不能为空');
        Response::redirect('/admin/nodes/profile');
    }
    if (!preg_match('#^https?://#i', $url)) {
        Session::flash('error', '地址必须以 http:// 或 https:// 开头');
        Response::redirect('/admin/nodes/profile');
    }
    Storage::json('nodes/profile', [
        'name' => $name,
        'url' => $url,
        'description' => $description,
        'theme' => $theme,
        'updated_at' => date('c'),
    ]);
    Config::set('modules.nodes.settings.public_announce', $announce);
    Config::save();
    Session::flash('success', '节点公告已更新');
    Response::redirect('/network');
});
