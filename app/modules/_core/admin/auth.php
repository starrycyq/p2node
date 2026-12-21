<?php
// 后台认证路由（安装、登录、登出）

Router::middleware('/admin(?!/login)', function () {
    if (!Auth::check()) {
        Response::redirect('/admin/login');
        return false;
    }
    return true;
});

// 安装向导：已安装后禁止访问（防重装攻击）
Router::get('/install', function () {
    if (Config::get('admin.installed')) {
        Response::redirect('/');
    }
    Template::setLayout('install');
    Template::render('install', ['title' => '安装向导']);
});

Router::post('/install', function () {
    if (Config::get('admin.installed')) {
        Response::redirect('/');
    }

    $siteName = Request::post('site_name', '我的个人空间');
    $siteDesc = Request::post('site_desc', '欢迎来到我的个人主页');
    $password = Request::post('password', '');

    if (empty($password) || strlen($password) < 8) {
        Session::flash('error', '请设置管理员密码（至少8位，建议包含大小写字母与数字）');
        Response::redirect('/install');
    }

    session_regenerate_id(true);

    Config::set('site.name', $siteName);
    Config::set('site.description', $siteDesc);
    Config::set('admin.password', Auth::hashPassword($password));
    Config::set('admin.installed', true);
    Config::set('api.token', bin2hex(random_bytes(32)));
    Config::save();

    Storage::json('blog/posts', [
        [
            'id' => 1,
            'title' => '你好,欢迎来到我的小站',
            'content' => "很高兴见到你!\n\n这里是我用自己的电脑搭建的小站——博客、作品、相册都在这里,慢慢看。\n\n## 这个站有什么\n\n- **博客**:我写的东西,想到什么写什么\n- **作品集**:做过的一些项目\n- **相册**:生活里拍的照片\n- **关于**:我是谁,在做什么\n\n有想法随时通过留言告诉我,或者直接打电话聊。\n\n以后常来玩。",
            'created_at' => date('Y-m-d H:i:s'),
            'tags' => ['随笔', '欢迎']
        ]
    ]);

    Storage::write('pages/about.md', "## 关于我\n\n在这里介绍一下自己吧！");

    Session::set('admin_logged_in', true);
    Auth::clearLoginFailures($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');
    Response::redirect('/admin');
});

Router::get('/admin/login', function () {
    if (Auth::check()) {
        Response::redirect('/admin');
    }
    Template::setLayout('admin');
    Template::render('admin/login', ['title' => '登录']);
});

Router::post('/admin/login', function () {
    Session::validateCsrf();
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    if (Auth::isLoginLocked($ip)) {
        $remaining = Auth::getRemainingLockoutTime($ip);
        $minutes = ceil($remaining / 60);
        Session::flash('error', "登录尝试次数过多，请 {$minutes} 分钟后再试");
        Response::redirect('/admin/login');
    }

    $password = Request::post('password');
    if (Auth::login($password)) {
        Auth::clearLoginFailures($ip);
        session_regenerate_id(true);
        Session::set('admin_logged_in', true);
        Response::redirect('/admin');
    }

    Auth::recordLoginFailure($ip);
    Session::flash('error', '密码错误');
    Response::redirect('/admin/login');
});

Router::get('/admin/logout', function () {
    Auth::logout();
    Response::redirect('/');
});
