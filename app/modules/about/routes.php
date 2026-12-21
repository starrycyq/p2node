<?php
// 关于模块 - 合并关于、简历、链接

Router::get('/about', function() {
    $content = Storage::read('pages/about.md');
    $resume = Storage::json('resume/data');
    $links = Storage::json('links/items');

    // 按分类整理链接
    $linkCategories = [];
    foreach ($links as $link) {
        $cat = $link['category'] ?? '其他';
        $linkCategories[$cat][] = $link;
    }

    Template::render('about/view', [
        'title' => '关于',
        'content' => $content ?: '还没有填写关于页面的内容。',
        'resume' => $resume,
        'linkCategories' => $linkCategories,
    ]);
});

// 后台:简历数据编辑(原 resume 模块的编辑能力并入此处,
// about 页面直接消费 resume/data)
Router::get('/admin/about/resume', function () {
    Auth::requireLogin();
    Template::setLayout('admin');
    Template::render('about/resume-edit', [
        'title' => '简历数据',
        'resume' => Storage::json('resume/data'),
    ]);
});

Router::post('/admin/about/resume', function () {
    Auth::requireLogin();
    Session::validateCsrf();
    $expRaw = Request::post('experience', []);
    $eduRaw = Request::post('education', []);
    $experience = [];
    if (is_array($expRaw)) {
        foreach ($expRaw as $i => $row) {
            if (empty($row['company'] ?? '')) continue;
            $experience[] = [
                'company' => $row['company'],
                'position' => $row['position'] ?? '',
                'period' => $row['period'] ?? '',
                'desc' => $row['desc'] ?? '',
            ];
        }
    }
    $education = [];
    if (is_array($eduRaw)) {
        foreach ($eduRaw as $i => $row) {
            if (empty($row['school'] ?? '')) continue;
            $education[] = [
                'school' => $row['school'],
                'major' => $row['major'] ?? '',
                'period' => $row['period'] ?? '',
                'degree' => $row['degree'] ?? '',
            ];
        }
    }
    Storage::json('resume/data', [
        'name' => Request::post('name'),
        'title' => Request::post('job_title'),
        'bio' => Request::post('bio'),
        'avatar' => Request::post('avatar'),
        'skills' => array_filter(array_map('trim', explode(',', Request::post('skills', '')))),
        'experience' => $experience,
        'education' => $education,
    ]);
    Session::flash('success', '简历数据已保存');
    Response::redirect('/about');
});
