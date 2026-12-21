<?php
Router::get('/files', function() {
    $files = Storage::list('uploads');
    Template::render('files/list', [
        'title' => '文件分享',
        'files' => $files
    ]);
});

Router::get('/files/download/(.+)', function($file) {
    $file = basename(urldecode($file));
    $uploadsDir = realpath(DATA_DIR . '/uploads');
    $filePath = realpath(DATA_DIR . '/uploads/' . $file);
    if ($uploadsDir === false || $filePath === false || strpos($filePath, $uploadsDir) !== 0) {
        http_response_code(404);
        echo '文件不存在';
        exit;
    }
    Response::download($filePath, $file);
});
