<?php
/**
 * 创作模块
 *
 * 展示音乐 MV 和影像作品。
 * 视频文件存放在 data/creation/mv/,元数据从 data/creation/items.json 读取。
 * URL 使用 slug 而非文件名,避免中文文件名编码问题。
 * 播放走 /creation/stream/{slug},支持 HTTP Range(进度条可拖)。
 */

Router::get('/creation', function() {
    $items = Storage::json('creation/items');
    if (!is_array($items)) $items = [];

    $mvDir = DATA_DIR . '/creation/mv';
    foreach ($items as &$item) {
        $path = $mvDir . '/' . ($item['file'] ?? '');
        $item['exists'] = is_file($path);
        $item['size'] = $item['exists'] ? filesize($path) : 0;
    }
    unset($item);

    Template::render('creation/list', [
        'title' => '创作',
        'items' => $items,
    ]);
});

// 通过 slug 查找元数据
function creation_find_by_slug($slug) {
    $items = Storage::json('creation/items');
    if (!is_array($items)) return null;
    foreach ($items as $item) {
        if (($item['slug'] ?? '') === $slug) return $item;
    }
    return null;
}

Router::get('/creation/play/([a-zA-Z0-9_-]+)', function($slug) {
    $meta = creation_find_by_slug($slug);
    if (!$meta || empty($meta['file'])) {
        http_response_code(404);
        Template::render('404', ['title' => '作品不存在']);
        return;
    }

    $mvDir = realpath(DATA_DIR . '/creation/mv');
    $filePath = realpath(DATA_DIR . '/creation/mv/' . $meta['file']);
    if ($mvDir === false || $filePath === false
        || (strpos($filePath, $mvDir . DIRECTORY_SEPARATOR) !== 0 && $filePath !== $mvDir)
        || !is_file($filePath)) {
        $meta['exists'] = false;
    } else {
        $meta['exists'] = true;
        $meta['size'] = filesize($filePath);
    }

    Template::render('creation/play', [
        'title' => ($meta['title'] ?? '未命名') . ' - 创作',
        'slug' => $slug,
        'meta' => $meta,
    ]);
});

/**
 * 视频流端点:支持 HTTP Range 请求,让浏览器可以拖动进度条
 * 通过 slug 查找实际文件,避免暴露中文文件名
 */
Router::get('/creation/stream/([a-zA-Z0-9_-]+)', function($slug) {
    $meta = creation_find_by_slug($slug);
    if (!$meta || empty($meta['file'])) {
        http_response_code(404);
        echo '文件不存在';
        exit;
    }

    $mvDir = realpath(DATA_DIR . '/creation/mv');
    $filePath = realpath(DATA_DIR . '/creation/mv/' . $meta['file']);

    if ($mvDir === false || $filePath === false
        || (strpos($filePath, $mvDir . DIRECTORY_SEPARATOR) !== 0 && $filePath !== $mvDir)
        || !is_file($filePath)) {
        http_response_code(404);
        echo '文件不存在';
        exit;
    }

    $size = filesize($filePath);
    $start = 0;
    $end = $size - 1;

    $range = $_SERVER['HTTP_RANGE'] ?? '';
    if (preg_match('/bytes=(\d+)-(\d*)/', $range, $m)) {
        $start = (int)$m[1];
        if (!empty($m[2])) $end = (int)$m[2];
        if ($start > $end || $start >= $size) {
            http_response_code(416);
            header('Content-Range: bytes */' . $size);
            exit;
        }
        http_response_code(206);
    }

    $length = $end - $start + 1;

    header('Content-Type: video/mp4');
    header('Accept-Ranges: bytes');
    header('Content-Length: ' . $length);
    header('Content-Range: bytes ' . $start . '-' . $end . '/' . $size);

    $fp = fopen($filePath, 'rb');
    fseek($fp, $start);
    $remaining = $length;
    while ($remaining > 0 && !feof($fp)) {
        $chunk = (int)min(1024 * 1024, $remaining);
        echo fread($fp, $chunk);
        flush();
        $remaining -= $chunk;
    }
    fclose($fp);
    exit;
});
