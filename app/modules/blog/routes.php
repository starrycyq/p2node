<?php
// 博客模块路由
//
// 系列配置从 data/blog/series.json 读取(用户可自定义),
// 文件不存在时回退为空数组(无系列筛选)。

$blogSeries = Storage::json('blog/series');

// 路由:博客首页(支持系列筛选)
Router::get('/blog', function() use ($blogSeries) {
    $allPosts = Storage::json('blog/posts');
    $series = $_GET['series'] ?? '';
    $perPage = 10;
    $page = max(1, intval($_GET['page'] ?? 1));

    if ($series) {
        $allPosts = array_filter($allPosts, fn($p) => ($p['series'] ?? '') === $series);
        $allPosts = array_values($allPosts);
    }

    $total = count($allPosts);
    $totalPages = max(1, ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;
    $posts = array_slice($allPosts, $offset, $perPage);

    $seriesCounts = [];
    foreach ($blogSeries as $s) $seriesCounts[$s['id']] = 0;
    foreach ($allPosts as $p) {
        $s = $p['series'] ?? '';
        if (isset($seriesCounts[$s])) $seriesCounts[$s]++;
    }

    Template::render('blog/list', [
        'title' => '博客',
        'posts' => $posts,
        'page' => $page,
        'totalPages' => $totalPages,
        'total' => $total,
        'series' => $blogSeries,
        'currentSeries' => $series,
        'seriesCounts' => $seriesCounts,
    ]);
});

// 路由:文章详情
Router::get('/blog/(\d+)', function($id) {
    $posts = Storage::json('blog/posts');
    $post = null;
    foreach ($posts as $p) {
        if ($p['id'] == $id) {
            $post = $p;
            break;
        }
    }
    if (!$post) {
        http_response_code(404);
        Template::render('404', ['title' => '文章不存在']);
        return;
    }
    Template::render('blog/view', [
        'title' => $post['title'],
        'post' => $post
    ]);
});