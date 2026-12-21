<?php
// 后台分类管理:blog.series 和 knowledge.stages
// 这两个配置文件存放在 data/ 目录,用户可在此可视化编辑

// ===== 博客系列管理 =====
Router::get('/admin/taxonomy/blog-series', function () {
    Auth::requireLogin();
    $series = Storage::json('blog/series');
    Template::setLayout('admin');
    Template::render('admin/taxonomy/blog-series', [
        'title' => '博客系列管理',
        'items' => $series,
    ]);
});

Router::post('/admin/taxonomy/blog-series', function () {
    Auth::requireLogin();
    Session::validateCsrf();

    // 接收表单数组:ids[], names[], colors[], icons[]
    $ids    = Request::post('ids', []);
    $names  = Request::post('names', []);
    $colors = Request::post('colors', []);
    $icons  = Request::post('icons', []);

    $series = [];
    if (is_array($names)) {
        for ($i = 0; $i < count($names); $i++) {
            $name = trim($names[$i] ?? '');
            if (empty($name)) continue;
            $id = trim($ids[$i] ?? '');
            if (empty($id)) {
                // 自动生成 id:取 name 的拼音首字母或直接用 name
                $id = preg_replace('/[^a-zA-Z0-9_-]/', '', $name);
                if (empty($id)) $id = 'series_' . ($i + 1);
            }
            $series[] = [
                'id'    => $id,
                'name'  => $name,
                'color' => trim($colors[$i] ?? '#6366f1'),
                'icon'  => trim($icons[$i] ?? ''),
            ];
        }
    }

    Storage::json('blog/series', $series);
    Logger::info('Blog series updated', ['count' => count($series)]);
    Session::flash('success', '博客系列已保存');
    Response::redirect('/admin/taxonomy/blog-series');
});

