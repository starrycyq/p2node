<?php
// 后台媒体管理（相册）

Router::get('/admin/gallery', function () {
    Auth::requireLogin();
    $albums = Storage::json('gallery/albums');
    Template::setLayout('admin');
    Template::render('admin/gallery/list', ['title' => '相册管理', 'albums' => $albums]);
});

Router::get('/admin/gallery/create', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('admin/gallery/edit', ['title' => '创建相册', 'album' => null]);
});

Router::post('/admin/gallery/create', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $albums = Storage::json('gallery/albums');
    $maxId = 0;
    foreach ($albums as $a) {
        if ($a['id'] > $maxId) $maxId = $a['id'];
    }
    $albums[] = [
        'id' => $maxId + 1,
        'title' => Request::post('title'),
        'description' => Request::post('description'),
        'images' => [],
        'created_at' => date('Y-m-d H:i:s')
    ];
    Storage::json('gallery/albums', $albums);
    Response::redirect('/admin/gallery');
});

Router::get('/admin/gallery/edit/(\d+)', function ($id) {
    Auth::requireLogin();
    $albums = Storage::json('gallery/albums');
    $album = null;
    foreach ($albums as $a) {
        if ($a['id'] == $id) {
            $album = $a;
            break;
        }
    }
    Template::setLayout('admin');
    Template::render('admin/gallery/edit', ['title' => '编辑相册', 'album' => $album]);
});

Router::post('/admin/gallery/edit/(\d+)', function ($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $albums = Storage::json('gallery/albums');
    foreach ($albums as &$a) {
        if ($a['id'] == $id) {
            $a['title'] = Request::post('title');
            $a['description'] = Request::post('description');
            $a['updated_at'] = date('Y-m-d H:i:s');
            break;
        }
    }
    Storage::json('gallery/albums', $albums);
    Response::redirect('/admin/gallery');
});

Router::post('/admin/gallery/delete', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $id = intval(Request::post('id', 0));
    $albums = Storage::json('gallery/albums');
    $albums = array_values(array_filter($albums, fn($a) => $a['id'] != $id));
    Storage::json('gallery/albums', $albums);
    Response::redirect('/admin/gallery');
});

Router::post('/admin/gallery/(\d+)/upload', function ($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $file = Request::validateUpload('image', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $uploadDir = DATA_DIR . '/uploads';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $filename = 'gallery_' . $id . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME)) . '.' . $ext;
        move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename);
        $albums = Storage::json('gallery/albums');
        foreach ($albums as &$a) {
            if ($a['id'] == $id) {
                $a['images'][] = '/uploads/' . $filename;
                break;
            }
        }
        Storage::json('gallery/albums', $albums);
    }
    Response::redirect("/admin/gallery/edit/$id");
});

Router::post('/admin/gallery/(\d+)/remove-image', function ($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $index = intval(Request::post('index', -1));
    $albums = Storage::json('gallery/albums');
    foreach ($albums as &$a) {
        if ($a['id'] == $id && isset($a['images'][$index])) {
            array_splice($a['images'], $index, 1);
            break;
        }
    }
    Storage::json('gallery/albums', $albums);
    Response::redirect("/admin/gallery/edit/$id");
});
