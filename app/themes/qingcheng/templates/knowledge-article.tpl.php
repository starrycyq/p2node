<?php
/**
 * 清诚主题 · 知识库文章模板
 * 展示如何用东方人文编辑风渲染一篇知识库文章
 *
 * 与博客文章模板(blog-post.tpl.php)的差异:
 *   1. 增加阶段面包屑,如「认知演进 › 01 认知的起点」
 *   2. 增加右侧 aside,展示本阶段目录(粘性定位 sticky top-24)
 *   3. 主内容区使用 12 列栅格,主内容占 8 列,目录占 4 列
 *
 * 变量说明:
 * @var array $article 当前文章对象,字段如下:
 *      - id       (string)  当前文章 ID(用于高亮目录中的当前项)
 *      - title    (string)  文章标题
 *      - stage    (string)  所属阶段名(冗余字段,可空)
 *      - content  (string)  正文 HTML,会被直接输出(请保证已过滤 XSS)
 *
 * @var array $stage 阶段对象,字段如下:
 *      - name     (string)  阶段名,如 "认知演进"
 *      - articles (array)   本阶段文章列表,每项:
 *              - id     (string) 文章 ID
 *              - number (string) 序号,如 "01"
 *              - title  (string) 文章标题
 *              - url    (string) 文章链接
 *
 * 使用示例:
 *   $article = ['id' => 'a01', 'title' => '认知的起点', 'content' => '...'];
 *   $stage   = ['name' => '认知演进', 'articles' => [...]];
 *   include __DIR__ . '/knowledge-article.tpl.php';
 */
?>
<!DOCTYPE html>
<html lang="zh-CN" class="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Template::escape($article['title'] ?? '文章标题') ?> · 清诚知识库</title>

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

    <!-- ============ 主体:主内容 + 右侧目录 ============ -->
    <div class="mx-auto max-w-[1200px] px-6 lg:px-8 py-16 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            <!-- 主内容(占 8 列) -->
            <article class="lg:col-span-8">
                <!-- 阶段面包屑 -->
                <nav class="flex items-center gap-2 mb-6 qc-mono text-muted-foreground" style="font-size:12px;letter-spacing:0.1em;">
                    <a href="#" class="hover:text-primary"><?= Template::escape($stage['name'] ?? '阶段') ?></a>
                    <span>›</span>
                    <span class="text-foreground"><?= Template::escape($article['title'] ?? '当前文章') ?></span>
                </nav>

                <!-- 大标题 -->
                <h1 class="qc-serif text-foreground" style="font-size: clamp(28px, 3.5vw, 40px); font-weight: 700; line-height: 1.25;">
                    <?= Template::escape($article['title'] ?? '文章标题') ?>
                </h1>

                <!-- 正文:套用 .article-content 排版系统 -->
                <div class="article-content mt-10">
                    <?= $article['content'] ?? '<p>正文内容(HTML)</p>' ?>
                </div>
            </article>

            <!-- 右侧:本阶段目录(占 4 列,粘性) -->
            <aside class="lg:col-span-4">
                <div class="sticky top-24">
                    <div class="qc-mono text-muted-foreground uppercase mb-4" style="font-size:11px;letter-spacing:0.2em;">
                        <?= Template::escape($stage['name'] ?? '阶段') ?> · 目录
                    </div>
                    <ul class="qc-divide">
                        <?php foreach ($stage['articles'] ?? [] as $item): ?>
                        <li>
                            <a href="<?= $item['url'] ?? '#' ?>"
                               class="qc-row-hover flex items-baseline gap-3 py-3 <?= ($item['id'] ?? '') === ($article['id'] ?? '') ? 'text-primary' : '' ?>">
                                <span class="qc-mono text-muted-foreground" style="font-size:12px;"><?= $item['number'] ?? '01' ?></span>
                                <span class="qc-sans" style="font-size:14px;"><?= Template::escape($item['title'] ?? '标题') ?></span>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>

        </div>
    </div>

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
