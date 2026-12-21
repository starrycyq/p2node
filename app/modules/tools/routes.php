<?php
// 工具聚合模块

Router::get('/tools', function() {
    $tools = [
        [
            'name' => '全网热榜',
            'desc' => '汇聚全网热点，一页尽览天下事',
            'url' => '/hotlist',
            'icon' => 'flame',
            'color' => 'from-red-500 to-orange-500',
        ],
        [
            'name' => '公共API',
            'desc' => '精心收集整理的互联网公共API接口',
            'url' => '/public-api',
            'icon' => 'plug',
            'color' => 'from-blue-500 to-cyan-500',
        ],
    ];

    Template::render('tools/list', [
        'title' => '工具',
        'tools' => $tools,
    ]);
});
