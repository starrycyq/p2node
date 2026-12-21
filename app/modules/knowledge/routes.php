<?php
// 知识库模块
//
// 阶段元数据从 data/knowledge/stages.json 读取(用户可自定义),
// 文件不存在时回退为空数组(无阶段)。

$stages = Storage::json('knowledge/stages');

// 路由:知识库首页
Router::get('/knowledge', function() use ($stages) {
    $articles = Storage::json('knowledge/articles');
    $counts = [];
    foreach ($articles as $a) {
        $sid = $a['stage'] ?? 0;
        $counts[$sid] = ($counts[$sid] ?? 0) + 1;
    }
    $stageCounts = [];
    foreach ($stages as $s) {
        $stageCounts[$s['id']] = $counts[$s['id']] ?? 0;
    }
    Template::render('knowledge/list', [
        'title' => '知识库',
        'stages' => $stages,
        'stageCounts' => $stageCounts,
    ]);
});

// 路由:阶段详情(按分类分组)
Router::get('/knowledge/stage/(\d+)', function($stageId) use ($stages) {
    $stage = null;
    foreach ($stages as $s) {
        if ($s['id'] == $stageId) { $stage = $s; break; }
    }
    if (!$stage) {
        http_response_code(404);
        Template::render('404', ['title' => '阶段不存在']);
        return;
    }
    $allArticles = Storage::json('knowledge/articles');
    $stageArticles = array_values(array_filter($allArticles, fn($a) => ($a['stage'] ?? 0) == $stageId));
    $grouped = [];
    foreach ($stageArticles as $article) {
        $cat = $article['category'] ?? '其他';
        $grouped[$cat][] = $article;
    }
    Template::render('knowledge/stage', [
        'title' => $stage['name'],
        'stage' => $stage,
        'articles' => $stageArticles,
        'grouped' => $grouped,
    ]);
});

// 路由:文章详情
Router::get('/knowledge/article/(\d+)/(\d+)', function($stageId, $articleId) {
    $allArticles = Storage::json('knowledge/articles');
    $article = null;
    foreach ($allArticles as $a) {
        if ($a['id'] == $articleId) {
            $article = $a;
            break;
        }
    }
    if (!$article) {
        http_response_code(404);
        Template::render('404', ['title' => '文章不存在']);
        return;
    }
    Template::render('knowledge/article', [
        'title' => $article['title'],
        'content' => $article['content'],
        'stageId' => $stageId,
        'article' => $article,
    ]);
});