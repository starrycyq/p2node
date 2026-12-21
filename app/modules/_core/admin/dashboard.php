<?php
// 后台仪表盘、设置、模块管理

Router::get('/admin', function () {
    Auth::requireLogin();
    $stats = [
        'posts' => count(Storage::json('blog/posts')),
        'portfolio' => count(Storage::json('portfolio/items')),
        'links' => count(Storage::json('links/items')),
        'timeline' => count(Storage::json('timeline/items')),
        'files' => count(Storage::list('uploads')),
    ];
    $modules = ModuleManager::getEnabled();
    Template::setLayout('admin');
    Template::render('admin/dashboard', [
        'title' => '后台管理',
        'stats' => $stats,
        'modules' => $modules
    ]);
});

Router::get('/admin/settings', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('admin/settings', ['title' => '站点设置']);
});

Router::post('/admin/settings', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    Config::set('site.name', Request::post('site_name'));
    Config::set('site.description', Request::post('site_desc'));
    Config::set('site.author', Request::post('site_author'));
    Config::set('site.keywords', Request::post('site_keywords'));
    Config::set('site.footer', Request::post('site_footer'));
    if (Request::post('password')) {
        $newPwd = Request::post('password');
        if (strlen($newPwd) < 8) {
            Session::flash('error', '新密码至少8位，建议包含大小写字母与数字');
            Response::redirect('/admin/settings');
        }
        Config::set('admin.password', Auth::hashPassword($newPwd));
    }
    Config::save();
    Session::flash('success', '设置已保存');
    Response::redirect('/admin/settings');
});

Router::get('/admin/modules', function () {
    Auth::requireLogin();
    $allModules = ModuleManager::all();
    Template::setLayout('admin');
    Template::render('admin/modules', [
        'title' => '模块管理',
        'allModules' => $allModules
    ]);
});

Router::post('/admin/modules', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $modules = Request::post('modules', []);
    foreach ($modules as $name => $config) {
        Config::set("modules.$name.enabled", isset($config['enabled']));
    }
    Config::save();
    Session::flash('success', '模块设置已保存');
    Response::redirect('/admin/modules');
});
