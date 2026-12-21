<?php
Router::get('/timeline', function() {
    $items = Storage::json('timeline/items');
    usort($items, fn($a, $b) => strtotime($b['date'] ?? 'now') - strtotime($a['date'] ?? 'now'));
    Template::render('timeline/list', [
        'title' => '时间线',
        'items' => $items
    ]);
});
