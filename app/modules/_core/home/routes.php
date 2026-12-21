<?php
// 首页路由
//
// 动态聚合已启用模块的数据,不硬编码模块名。
// 通过 ModuleManager::getEnabled() 获取已启用模块,
// 只读取有 content_type 且 storage=json 的模块数据。

Router::get('/', function () {
    $enabledModules = ModuleManager::getEnabled();

    // 按模块名聚合数据(只读取已启用模块)
    $posts = isset($enabledModules['blog']) ? Storage::json('blog/posts') : [];
    $items = isset($enabledModules['portfolio']) ? Storage::json('portfolio/items') : [];
    $links = isset($enabledModules['links']) ? Storage::json('links/items') : [];
    $timeline = isset($enabledModules['timeline']) ? Storage::json('timeline/items') : [];
    $albums = isset($enabledModules['gallery']) ? Storage::json('gallery/albums') : [];
    $files = isset($enabledModules['files']) ? Storage::list('uploads') : [];

    Template::render('home', [
        'title' => '首页',
        'posts' => $posts,
        'items' => $items,
        'links' => $links,
        'timeline' => $timeline,
        'albums' => $albums,
        'files' => $files,
    ]);
});