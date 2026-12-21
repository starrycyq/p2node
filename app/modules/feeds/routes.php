<?php
/**
 * 外部源聚合模块(基础能力)
 *
 * 与 hotlist/public-api 等"个人内容形态"不同,本模块提供的是通用能力:
 * 用户在后台配置外部 JSON 数据源(名称/URL/JSON 路径/字段映射),
 * 前台统一聚合展示,带 TTL 缓存。
 *
 * 想聚合热榜?配置几个热榜 API 即可。
 * 想浏览公开 API 目录?配置目录 JSON 即可。
 * 内容形态由用户的配置决定,不在框架里写死。
 */

function feeds_fetch_source($source) {
    $url = $source['url'] ?? '';
    if ($url === '') return [];
    $ctx = stream_context_create([
        'http' => ['timeout' => 8, 'user_agent' => 'P2Node-Feeds/1.0'],
        'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
    ]);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) return [];
    $data = json_decode($raw, true);
    if (!is_array($data)) return [];

    // 按 json_path 提取条目数组(如 "data" / "results" / 顶层即数组本身)
    $path = $source['json_path'] ?? '';
    if ($path !== '') {
        foreach (explode('.', $path) as $seg) {
            if (!is_array($data) || !array_key_exists($seg, $data)) return [];
            $data = $data[$seg];
        }
    }
    if (!is_array($data)) return [];

    $titleField = $source['title_field'] ?? 'title';
    $linkField = $source['link_field'] ?? 'url';
    $items = [];
    foreach ($data as $entry) {
        if (!is_array($entry)) continue;
        $items[] = [
            'title' => (string)($entry[$titleField] ?? ''),
            'url' => (string)($entry[$linkField] ?? ''),
            'raw' => $entry,
        ];
    }
    return $items;
}

Router::get('/feeds', function () {
    $sources = Storage::json('feeds/sources');
    $ttl = (int) Config::get('modules.feeds.settings.cache_ttl', 30) * 60;
    $cache = Storage::json('feeds/cache');
    $now = time();
    $groups = [];

    foreach ($sources as $source) {
        $cid = $source['id'] ?? $source['name'];
        $cached = $cache[$cid] ?? null;
        $items = null;
        if ($cached && ($now - ($cached['fetched_at'] ?? 0)) < $ttl) {
            $items = $cached['items'];
        }
        if ($items === null) {
            $items = feeds_fetch_source($source);
            $cache[$cid] = ['fetched_at' => $now, 'items' => $items];
        }
        $groups[] = [
            'name' => $source['name'] ?? '',
            'items' => $items,
        ];
    }
    Storage::json('feeds/cache', $cache);

    Template::render('feeds/list', [
        'title' => '动态聚合',
        'groups' => $groups,
    ]);
});

// 后台:数据源管理(列表/添加/删除)
Router::get('/admin/feeds/sources', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('feeds/sources-list', [
        'title' => '数据源管理',
        'items' => Storage::json('feeds/sources'),
    ]);
});

Router::post('/admin/feeds/sources/create', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $name = trim(Request::post('name', ''));
    $url = rtrim(trim(Request::post('url', '')), '/');
    $jsonPath = trim(Request::post('json_path', ''));
    $titleField = trim(Request::post('title_field', 'title'));
    $linkField = trim(Request::post('link_field', 'url'));
    $refresh = max(1, (int) Request::post('refresh_minutes', 30));

    if ($name === '' || $url === '') {
        Session::flash('error', '名称和 URL 不能为空');
        Response::redirect('/admin/feeds/sources');
    }
    if (!preg_match('#^https?://#i', $url)) {
        Session::flash('error', 'URL 必须以 http:// 或 https:// 开头');
        Response::redirect('/admin/feeds/sources');
    }
    $sources = Storage::json('feeds/sources');
    $sources[] = [
        'id' => max(array_column($sources, 'id'), 0) + 1,
        'name' => $name,
        'url' => $url,
        'json_path' => $jsonPath,
        'title_field' => $titleField,
        'link_field' => $linkField,
        'refresh_minutes' => $refresh,
    ];
    Storage::json('feeds/sources', $sources);
    Session::flash('success', "已添加数据源 {$name}");
    Response::redirect('/admin/feeds/sources');
});

Router::post('/admin/feeds/sources/delete', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $id = (int) Request::post('id', 0);
    $sources = Storage::json('feeds/sources');
    $sources = array_values(array_filter($sources, fn($s) => (int)($s['id'] ?? 0) !== $id));
    Storage::json('feeds/sources', $sources);
    $cache = Storage::json('feeds/cache');
    unset($cache[$id]);
    Storage::json('feeds/cache', $cache);
    Session::flash('success', '已删除数据源');
    Response::redirect('/admin/feeds/sources');
});

// 后台:手动刷新缓存
Router::post('/admin/feeds/refresh', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $cache = Storage::json('feeds/cache');
    $sources = Storage::json('feeds/sources');
    foreach ($sources as $source) {
        $cid = $source['id'] ?? $source['name'];
        $cache[$cid] = [
            'fetched_at' => time(),
            'items' => feeds_fetch_source($source),
        ];
    }
    Storage::json('feeds/cache', $cache);
    Session::flash('success', '已刷新全部数据源');
    Response::redirect('/feeds');
});
