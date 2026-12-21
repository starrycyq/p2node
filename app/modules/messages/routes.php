<?php
// 留言模块路由

// ===== 访客可见:留言页 =====
Router::get('/messages', function() {
    // 留言墙:只显示已回复的留言(隐藏邮箱,保隐私)
    $all = Storage::json('messages/items');
    $messages = array_filter($all, fn($m) => ($m['status'] ?? '') === 'replied');
    usort($messages, fn($a, $b) => strtotime($b['replied_at'] ?? $b['created_at']) - strtotime($a['replied_at'] ?? $a['created_at']));

    Template::render('messages/visitor', [
        'title' => '留言',
        'messages' => array_slice($messages, 0, 20),
    ]);
});

// ===== 公开 API：访客提交留言 =====
// 防护措施:限流 + 蜜罐字段 + 邮箱格式校验 + 长度限制
Router::post('/api/messages', function() {
    // 限流：每 IP 每 60 秒最多 5 条，防留言轰炸/磁盘填满
    if (!RateLimit::check('messages', null, 5, 60)) {
        Response::json(['error' => '提交太频繁，请稍后再试'], 429);
    }

    $name = trim(Request::post('name', ''));
    $email = trim(Request::post('email', ''));
    $content = trim(Request::post('content', ''));

    // 蜜罐字段:正常表单隐藏不显示,机器人常会自动填充 url/website 字段。
    // 命中则静默返回成功(不存储),让机器人以为得手,避免其换字段重试。
    $honeypot = trim(Request::post('website', ''));
    if ($honeypot !== '') {
        Response::json(['success' => true, 'message' => '留言已收到，会尽快回复']);
    }

    if (empty($name)) {
        Response::json(['error' => '请填写昵称'], 400);
    }
    if (empty($content)) {
        Response::json(['error' => '请填写留言内容'], 400);
    }
    if (mb_strlen($name) > 50) {
        Response::json(['error' => '昵称不能超过50个字符'], 400);
    }
    if (mb_strlen($content) > 2000) {
        Response::json(['error' => '留言内容不能超过2000个字符'], 400);
    }
    // 邮箱选填,但填了就校验格式
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        Response::json(['error' => '邮箱格式不正确'], 400);
    }

    $messages = Storage::json('messages/items');
    $maxId = 0;
    foreach ($messages as $m) {
        if ($m['id'] > $maxId) $maxId = $m['id'];
    }

    $message = [
        'id' => $maxId + 1,
        'name' => $name,
        'email' => $email,
        'content' => $content,
        'reply' => '',
        'status' => 'pending',
        'created_at' => date('Y-m-d H:i:s'),
        'replied_at' => '',
    ];

    $messages[] = $message;
    Storage::json('messages/items', $messages);

    Response::json(['success' => true, 'message' => '留言已收到，会尽快回复']);
});

// ===== 后台管理：查看留言列表 =====
Router::get('/admin/messages', function() {
    Auth::requireLogin();
    $messages = Storage::json('messages/items');
    // 按时间倒序
    usort($messages, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));
    Template::setLayout('admin');
    Template::render('admin/messages/list', [
        'title' => '留言管理',
        'messages' => $messages,
    ]);
});

// ===== 后台管理：查看留言详情 =====
Router::get('/admin/messages/view/(\d+)', function($id) {
    Auth::requireLogin();
    $messages = Storage::json('messages/items');
    $message = null;
    foreach ($messages as $m) {
        if ($m['id'] == $id) {
            $message = $m;
            break;
        }
    }
    if (!$message) {
        Response::redirect('/admin/messages');
    }
    // 标记为已读
    if ($message['status'] === 'pending') {
        foreach ($messages as &$m) {
            if ($m['id'] == $id) {
                $m['status'] = 'read';
                break;
            }
        }
        Storage::json('messages/items', $messages);
    }
    Template::setLayout('admin');
    Template::render('admin/messages/view', [
        'title' => '查看留言',
        'message' => $message,
    ]);
});

// ===== 后台管理：回复留言 =====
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

// ===== 后台管理：归档留言 =====
Router::post('/admin/messages/archive/(\d+)', function($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $messages = Storage::json('messages/items');
    foreach ($messages as &$m) {
        if ($m['id'] == $id) {
            $m['status'] = 'archived';
            break;
        }
    }
    Storage::json('messages/items', $messages);
    Session::flash('success', '已归档');
    Response::redirect('/admin/messages');
});

// ===== 后台管理：删除留言 =====
Router::post('/admin/messages/delete/(\d+)', function($id) {
    Auth::requireLogin();
    Session::validateCsrf();
    $messages = Storage::json('messages/items');
    $messages = array_values(array_filter($messages, fn($m) => $m['id'] != $id));
    Storage::json('messages/items', $messages);
    Session::flash('success', '已删除');
    Response::redirect('/admin/messages');
});

// ===== 后台管理：未读留言数（供通知用） =====
Router::get('/api/messages/unread', function() {
    Api::requireAuth();
    $messages = Storage::json('messages/items');
    $count = 0;
    foreach ($messages as $m) {
        if ($m['status'] === 'pending') $count++;
    }
    Api::json(['count' => $count]);
});
