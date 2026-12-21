<?php
// 后台内容管理(博客、作品集、链接、页面、文件、留言)
//
// 分类元数据(blog.series)从 data/ 目录读取,
// 用户可在后台"分类管理"页面(/admin/taxonomy)可视化编辑。

// ===== 博客管理 =====
Router::get('/admin/blog', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('admin/blog/list', [
        'title' => '文章管理',
        'posts' => Storage::json('blog/posts')
    ]);
});

Router::get('/admin/blog/create', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('admin/blog/edit', ['title' => '新建文章', 'item' => null]);
});

Router::post('/admin/blog/create', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $posts = Storage::json('blog/posts');
    $maxId = 0;
    foreach ($posts as $p) {
        if ($p['id'] > $maxId) $maxId = $p['id'];
    }
    $posts[] = [
        'id' => $maxId + 1,
        'title' => Request::post('title'),
        'content' => Request::post('content'),
        'created_at' => date('Y-m-d H:i:s'),
        'tags' => array_filter(array_map('trim', explode(',', Request::post('tags', ''))))
    ];
    Storage::json('blog/posts', $posts);
    Response::redirect('/admin/blog');
});

Router::get('/admin/blog/edit/(\d+)', function ($id) {
    Auth::requireLogin();
    $posts = Storage::json('blog/posts');
    $post = null;
    foreach ($posts as $p) {
        if ($p['id'] == $id) {
            $post = $p;
            break;
        }
    }
    Template::setLayout('admin');
    Template::render('admin/blog/edit', ['title' => '编辑文章', 'item' => $post]);
});

Router::post('/admin/blog/edit/(\d+)', function ($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $posts = Storage::json('blog/posts');
    foreach ($posts as &$p) {
        if ($p['id'] == $id) {
            $p['title'] = Request::post('title');
            $p['content'] = Request::post('content');
            $p['tags'] = array_filter(array_map('trim', explode(',', Request::post('tags', ''))));
            $p['updated_at'] = date('Y-m-d H:i:s');
            break;
        }
    }
    Storage::json('blog/posts', $posts);
    Response::redirect('/admin/blog');
});

Router::post('/admin/blog/delete', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $id = intval(Request::post('id', 0));
    $posts = Storage::json('blog/posts');
    $posts = array_values(array_filter($posts, fn($p) => $p['id'] != $id));
    Storage::json('blog/posts', $posts);
    Response::redirect('/admin/blog');
});

// ===== 文件管理 =====
Router::get('/admin/files', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('admin/files/list', [
        'title' => '文件管理',
        'files' => Storage::list('uploads')
    ]);
});

Router::post('/admin/files/upload', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $file = Request::validateUpload('file');
    if ($file && $file['error'] === UPLOAD_ERR_OK) {
        $uploadDir = DATA_DIR . '/uploads';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'pdf', 'txt', 'zip', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'md', 'json', 'csv'];
        if (!in_array($ext, $allowedExts, true)) {
            Session::flash('error', '不允许的文件类型: ' . $ext);
            Response::redirect('/admin/files');
        }
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', pathinfo($file['name'], PATHINFO_FILENAME)) . '.' . $ext;
        move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename);
    }
    Response::redirect('/admin/files');
});

Router::get('/admin/files/delete/(.+)', function ($file) {
    Response::redirect('/admin/files');
});

Router::post('/admin/files/delete', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $file = Request::post('file', '');
    $file = basename($file);
    Storage::delete('uploads/' . $file);
    Response::redirect('/admin/files');
});

// ===== 页面管理 =====
Router::get('/admin/pages', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('admin/pages', [
        'title' => '页面管理',
        'about' => Storage::read('pages/about.md')
    ]);
});

Router::post('/admin/pages/about', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    Storage::write('pages/about.md', Request::post('content'));
    Session::flash('success', '关于页面已更新');
    Response::redirect('/admin/pages');
});

// ===== 作品集管理 =====
Router::get('/admin/portfolio', function () {
    Auth::requireLogin();
    $items = Storage::json('portfolio/items');
    usort($items, fn($a, $b) => ($a['order'] ?? 0) - ($b['order'] ?? 0));
    Template::setLayout('admin');
    Template::render('admin/portfolio/list', ['title' => '作品集管理', 'items' => $items]);
});

Router::get('/admin/portfolio/create', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('admin/portfolio/edit', ['title' => '添加作品', 'item' => null]);
});

Router::post('/admin/portfolio/create', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $items = Storage::json('portfolio/items');
    $maxId = 0;
    foreach ($items as $i) {
        if ($i['id'] > $maxId) $maxId = $i['id'];
    }
    $items[] = [
        'id' => $maxId + 1,
        'title' => Request::post('title'),
        'description' => Request::post('description'),
        'image' => Request::post('image'),
        'url' => Request::post('url'),
        'tags' => array_filter(array_map('trim', explode(',', Request::post('tags', '')))),
        'order' => intval(Request::post('order', 0))
    ];
    Storage::json('portfolio/items', $items);
    Response::redirect('/admin/portfolio');
});

Router::get('/admin/portfolio/edit/(\d+)', function ($id) {
    Auth::requireLogin();
    $items = Storage::json('portfolio/items');
    $item = null;
    foreach ($items as $i) {
        if ($i['id'] == $id) {
            $item = $i;
            break;
        }
    }
    Template::setLayout('admin');
    Template::render('admin/portfolio/edit', ['title' => '编辑作品', 'item' => $item]);
});

Router::post('/admin/portfolio/edit/(\d+)', function ($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $items = Storage::json('portfolio/items');
    foreach ($items as &$i) {
        if ($i['id'] == $id) {
            $i['title'] = Request::post('title');
            $i['description'] = Request::post('description');
            $i['image'] = Request::post('image');
            $i['url'] = Request::post('url');
            $i['tags'] = array_filter(array_map('trim', explode(',', Request::post('tags', ''))));
            $i['order'] = intval(Request::post('order', 0));
            $i['updated_at'] = date('Y-m-d H:i:s');
            break;
        }
    }
    Storage::json('portfolio/items', $items);
    Response::redirect('/admin/portfolio');
});

Router::post('/admin/portfolio/delete', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $id = intval(Request::post('id', 0));
    $items = Storage::json('portfolio/items');
    $items = array_values(array_filter($items, fn($i) => $i['id'] != $id));
    Storage::json('portfolio/items', $items);
    Response::redirect('/admin/portfolio');
});

// ===== 链接管理 =====
Router::get('/admin/links', function () {
    Auth::requireLogin();
    $items = Storage::json('links/items');
    Template::setLayout('admin');
    Template::render('admin/links/list', ['title' => '链接管理', 'items' => $items]);
});

Router::get('/admin/links/create', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('admin/links/edit', ['title' => '添加链接', 'item' => null]);
});

Router::post('/admin/links/create', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $items = Storage::json('links/items');
    $maxId = 0;
    foreach ($items as $i) {
        if ($i['id'] > $maxId) $maxId = $i['id'];
    }
    $items[] = [
        'id' => $maxId + 1,
        'title' => Request::post('title'),
        'url' => Request::post('url'),
        'description' => Request::post('description'),
        'icon' => Request::post('icon'),
        'category' => Request::post('category'),
        'order' => intval(Request::post('order', 0))
    ];
    Storage::json('links/items', $items);
    Response::redirect('/admin/links');
});

Router::get('/admin/links/edit/(\d+)', function ($id) {
    Auth::requireLogin();
    $items = Storage::json('links/items');
    $item = null;
    foreach ($items as $i) {
        if ($i['id'] == $id) {
            $item = $i;
            break;
        }
    }
    Template::setLayout('admin');
    Template::render('admin/links/edit', ['title' => '编辑链接', 'item' => $item]);
});

Router::post('/admin/links/edit/(\d+)', function ($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $items = Storage::json('links/items');
    foreach ($items as &$i) {
        if ($i['id'] == $id) {
            $i['title'] = Request::post('title');
            $i['url'] = Request::post('url');
            $i['description'] = Request::post('description');
            $i['icon'] = Request::post('icon');
            $i['category'] = Request::post('category');
            $i['order'] = intval(Request::post('order', 0));
            break;
        }
    }
    Storage::json('links/items', $items);
    Response::redirect('/admin/links');
});

Router::post('/admin/links/delete', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $id = intval(Request::post('id', 0));
    $items = Storage::json('links/items');
    $items = array_values(array_filter($items, fn($i) => $i['id'] != $id));
    Storage::json('links/items', $items);
    Response::redirect('/admin/links');
});

// ===== 留言管理 =====
Router::get('/admin/messages', function() {
    Auth::requireLogin();
    $messages = Storage::json('messages/items');
    usort($messages, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));
    Template::setLayout('admin');
    Template::render('admin/messages/list', [
        'title' => '留言管理',
        'messages' => $messages,
    ]);
});

Router::get('/admin/messages/view/(\d+)', function($id) {
    Auth::requireLogin();
    $messages = Storage::json('messages/items');
    $message = null;
    foreach ($messages as $m) {
        if ($m['id'] == $id) { $message = $m; break; }
    }
    if (!$message) { Response::redirect('/admin/messages'); }
    if ($message['status'] === 'pending') {
        foreach ($messages as &$m) {
            if ($m['id'] == $id) { $m['status'] = 'read'; break; }
        }
        Storage::json('messages/items', $messages);
    }
    Template::setLayout('admin');
    Template::render('admin/messages/view', [
        'title' => '查看留言',
        'message' => $message,
    ]);
});

Router::post('/admin/messages/reply/(\d+)', function($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $reply = trim(Request::post('reply', ''));
    if (empty($reply)) {
        Session::flash('error', '请输入回复内容');
        Response::redirect("/admin/messages/view/$id");
    }
    $messages = Storage::json('messages/items');
    foreach ($messages as &$m) {
        if ($m['id'] == $id) {
            $m['reply'] = $reply;
            $m['status'] = 'replied';
            $m['replied_at'] = date('Y-m-d H:i:s');
            break;
        }
    }
    Storage::json('messages/items', $messages);
    Session::flash('success', '回复已发送');
    Response::redirect("/admin/messages/view/$id");
});

Router::post('/admin/messages/archive/(\d+)', function($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $messages = Storage::json('messages/items');
    foreach ($messages as &$m) {
        if ($m['id'] == $id) { $m['status'] = 'archived'; break; }
    }
    Storage::json('messages/items', $messages);
    Session::flash('success', '已归档');
    Response::redirect('/admin/messages');
});

Router::post('/admin/messages/delete/(\d+)', function($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $messages = Storage::json('messages/items');
    $messages = array_values(array_filter($messages, fn($m) => $m['id'] != $id));
    Storage::json('messages/items', $messages);
    Session::flash('success', '已删除');
    Response::redirect('/admin/messages');
});

// 注:访客提交留言的公开 API(POST /api/messages)由 messages 模块统一提供,
// 见 app/modules/messages/routes.php(含限流、邮箱校验、蜜罐字段)。
// 本文件仅保留留言的后台管理路由(列表/查看/回复/归档/删除)。
