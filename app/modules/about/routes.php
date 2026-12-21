<?php
// 关于模块 - 合并关于、简历、链接

Router::get('/about', function() {
    $content = Storage::read('pages/about.md');
    $resume = Storage::json('resume/data');
    $links = Storage::json('links/items');

    // 按分类整理链接
    $linkCategories = [];
    foreach ($links as $link) {
        $cat = $link['category'] ?? '其他';
        $linkCategories[$cat][] = $link;
    }

    Template::render('about/view', [
        'title' => '关于',
        'content' => $content ?: '还没有填写关于页面的内容。',
        'resume' => $resume,
        'linkCategories' => $linkCategories,
    ]);
});
