<?php
/**
 * 清诚主题 · 博客文章模板
 * 展示如何用东方人文编辑风渲染一篇博客文章
 *
 * 变量说明:
 * @var array $post 文章对象,字段如下:
 *      - title        (string)  文章标题
 *      - series       (string)  所属系列(印章风标签)
 *      - published_at (string)  发布日期,如 "2026-03-15",会被 strtotime 解析
 *      - reading_time (int)     阅读时长(分钟)
 *      - epigraph     (string)  题记(可选)
 *      - tags         (array)   标签数组,如 ["诚", "本源"]
 *      - content      (string)  正文 HTML,会被直接输出(请保证已过滤 XSS)
 *
 * 引入的样式:
 *      - tokens.css         设计 Token(颜色/字号/字距)
 *      - components.css     组件类(qc-tag-seal / qc-row-hover 等)
 *      - prose.css          文章排版系统(.article-content)
 *      - floating-tools.css 悬浮工具样式
 *
 * 使用示例:
 *   $post = ['title' => '天为什么是诚的', 'series' => '诚与妄', ...];
 *   include __DIR__ . '/blog-post.tpl.php';
 */
?>
<!DOCTYPE html>
<html lang="zh-CN" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Template::escape($post['title'] ?? '文章标题') ?> · 清诚</title>

    <!-- 清诚主题:设计 Token -->
    <link rel="stylesheet" href="/themes/qingcheng/tokens.css">
    <!-- 清诚主题:组件类 -->
    <link rel="stylesheet" href="/themes/qingcheng/components.css">
    <!-- 清诚主题:文章排版系统 -->
    <link rel="stylesheet" href="/themes/qingcheng/prose.css">
    <!-- 清诚主题:悬浮工具样式 -->
    <link rel="stylesheet" href="/themes/qingcheng/floating-tools.css">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@1.8.0/dist/umd/lucide.min.js"></script>
    <!-- Tailwind CSS (按需) -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.3.1/dist/index.global.js"></script>
</head>
<body class="min-h-screen">

    <!-- ============ 顶栏导航(此处 PHP 开发者可 include 共享 header) ============ -->
    <header class="sticky top-0 z-50 bg-background border-b border-border">
        <!-- ... 导航内容,可 include __DIR__ . '/../partials/header.php' ... -->
    </header>

    <!-- ============ 文章头 ============ -->
    <article class="mx-auto max-w-[1200px] px-6 lg:px-8 py-16 lg:py-24">
        <!-- 系列 + 日期 + 阅读时长 -->
        <div class="flex items-center gap-4 mb-6">
            <span class="qc-tag-seal"><?= Template::escape($post['series'] ?? '系列') ?></span>
            <span class="qc-mono text-muted-foreground" style="font-size:12px;">
                <?= date('Y.m.d', strtotime($post['published_at'] ?? 'now')) ?>
                <span class="mx-2">·</span>
                <?= Template::escape($post['reading_time'] ?? '8') ?> 分钟阅读
            </span>
        </div>

        <!-- 宋体大标题 -->
        <h1 class="qc-serif text-foreground" style="font-size: clamp(32px, 4vw, 48px); font-weight: 700; line-height: 1.2; letter-spacing: 0.01em;">
            <?= Template::escape($post['title'] ?? '文章标题') ?>
        </h1>

        <!-- 题记(可选) -->
        <?php if (!empty($post['epigraph'])): ?>
        <p class="qc-serif text-secondary mt-6" style="font-size: 18px; font-style: italic; line-height: 1.7;">
            <?= Template::escape($post['epigraph']) ?>
        </p>
        <?php endif; ?>

        <!-- 正文:套用 .article-content 排版系统 -->
        <div class="article-content mt-12" style="max-width:720px;">
            <?= $post['content'] ?? '<p>正文内容(HTML)</p>' ?>
        </div>

        <!-- 标签 -->
        <?php if (!empty($post['tags'])): ?>
        <div class="flex flex-wrap gap-2 mt-12 pt-8 border-t border-border">
            <?php foreach ($post['tags'] as $tag): ?>
            <span class="qc-tag-seal"><?= Template::escape($tag) ?></span>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </article>

    <!-- ============ 上下篇导航(此处可填入动态数据) ============ -->
    <nav class="border-t border-border">
        <div class="mx-auto max-w-[1200px] px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- 上一篇 -->
            <a href="#" class="qc-row-hover group">
                <div class="qc-mono text-muted-foreground uppercase mb-2" style="font-size:11px;letter-spacing:0.2em;">← 上一篇</div>
                <div class="qc-serif text-foreground" style="font-size:18px;font-weight:600;">上一篇标题</div>
            </a>
            <!-- 下一篇 -->
            <a href="#" class="qc-row-hover group text-right">
                <div class="qc-mono text-muted-foreground uppercase mb-2" style="font-size:11px;letter-spacing:0.2em;">下一篇 →</div>
                <div class="qc-serif text-foreground" style="font-size:18px;font-weight:600;">下一篇标题</div>
            </a>
        </div>
    </nav>

    <!-- ============ 页脚(此处 PHP 开发者可 include 共享 footer) ============ -->
    <footer class="border-t border-border">
        <!-- ... 页脚内容,可 include __DIR__ . '/../partials/footer.php' ... -->
    </footer>

    <!-- ============ 悬浮工具(联系 + 回到顶部) ============ -->
    <?php include __DIR__ . '/../floating-tools.html'; ?>
    <script src="/themes/qingcheng/floating-tools.js"></script>
    <script>lucide.createIcons();</script>
</body>
</html>
