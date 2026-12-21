<?php
Router::get('/links', function() {
    $items = Storage::json('links/items');
    $categories = [];
    foreach ($items as $item) {
        $cat = $item['category'] ?? '未分类';
        $categories[$cat][] = $item;
    }
    Template::render('links/list', [
        'title' => '链接',
        'items' => $items,
        'categories' => $categories
    ]);
});
