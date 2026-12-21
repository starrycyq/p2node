<?php
Router::get('/gallery', function() {
    $albums = Storage::json('gallery/albums');
    Template::render('gallery/list', [
        'title' => '相册',
        'albums' => $albums
    ]);
});

Router::get('/gallery/(\d+)', function($id) {
    $albums = Storage::json('gallery/albums');
    $album = null;
    foreach ($albums as $a) {
        if ($a['id'] == $id) {
            $album = $a;
            break;
        }
    }
    if (!$album) {
        http_response_code(404);
        Template::render('404', ['title' => '相册不存在']);
        return;
    }
    Template::render('gallery/view', [
        'title' => $album['title'],
        'album' => $album
    ]);
});
