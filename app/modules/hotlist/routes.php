<?php
// 全网热榜模块
//
// 这是一个"如何集成外部数据源"的示例模块。
// 默认配置假设项目根目录下有 pacong/ 爬虫项目（私有，不开源），
// 新用户克隆框架后 pacong/ 不存在，/hotlist 页面仍可正常打开
// （显示空状态），只是无法刷新数据。
//
// 想接入自己的数据源，请修改下面的 refresh 路由：
//   - 替换 $pacongDir 为你的数据源目录
//   - 替换 run_crawl.py 为你的爬虫入口
//   - 输出 JSON 格式：{"results": {平台名: {site_name, items[{title,url,hot_value}]}}}
// 或直接手动写入 data/hotlist_cache.json，格式同上。

Router::get('/hotlist', function() {
    $cacheFile = DATA_DIR . '/hotlist_cache.json';
    $cacheTime = 300;
    $data = null;

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTime) {
        $data = json_decode(file_get_contents($cacheFile), true);
    }

    Template::render('hotlist/list', [
        'title' => '全网热榜',
        'data' => $data
    ]);
});

Router::get('/hotlist/refresh', function() {
    Auth::requireLogin();

    $pacongDir = ROOT_DIR . '/pacong';
    $crawlerScript = $pacongDir . '/run_crawl.py';

    // 优雅降级：数据源未配置时，提示用户如何接入
    if (!is_dir($pacongDir) || !file_exists($crawlerScript)) {
        Template::render('hotlist/list', [
            'title' => '全网热榜',
            'data' => null,
            'error' => '数据源未配置。请将爬虫项目放在项目根目录的 pacong/ 下，或修改 app/modules/hotlist/routes.php 接入自己的数据源。'
        ]);
        return;
    }

    $cmd = escapeshellarg('python') . ' ' . escapeshellarg($crawlerScript) . ' ' . escapeshellarg('--timeout') . ' ' . escapeshellarg('60');

    $descriptorspec = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w']
    ];

    $process = proc_open($cmd, $descriptorspec, $pipes, $pacongDir);
    $output = '';
    $error = '';

    if (is_resource($process)) {
        fclose($pipes[0]);
        $output = stream_get_contents($pipes[1]);
        $error = stream_get_contents($pipes[2]);
        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($process);
    }

    if ($output) {
        $parsed = json_decode($output, true);
        if ($parsed) {
            $parsed['cache_time'] = date('Y-m-d H:i:s');
            file_put_contents(DATA_DIR . '/hotlist_cache.json', json_encode($parsed, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            header('Location: /hotlist');
            exit;
        }
    }

    Template::render('hotlist/list', [
        'title' => '全网热榜',
        'data' => null,
        'error' => $error ?: '爬取失败，请重试'
    ]);
});

Router::get('/hotlist/api/all', function() {
    $cacheFile = DATA_DIR . '/hotlist_cache.json';
    if (file_exists($cacheFile)) {
        header('Content-Type: application/json');
        echo file_get_contents($cacheFile);
        return;
    }
    Response::json(['error' => 'No data yet. Visit /hotlist/refresh first.'], 404);
});
