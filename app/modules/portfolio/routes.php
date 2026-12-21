<?php
Router::get('/portfolio', function() {
    $items = Storage::json('portfolio/items');
    usort($items, fn($a, $b) => ($a['order'] ?? 0) - ($b['order'] ?? 0));
    Template::render('portfolio/list', [
        'title' => '作品集',
        'items' => $items
    ]);
});
