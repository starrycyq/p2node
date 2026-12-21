<div class="max-w-3xl mx-auto px-6 py-16 md:py-24">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm qc-mono mb-12"
         style="color:var(--qc-muted-foreground);"
         data-aos="fade-up">
        <a href="/" class="qc-underline">首页</a>
        <span>/</span>
        <a href="/knowledge" class="qc-underline">知识库</a>
        <span>/</span>
        <a href="/knowledge/stage/<?= $stageId ?>" class="qc-underline">第<?= ['一','二','三','四','五'][$stageId-1] ?? '' ?>阶段</a>
        <span>/</span>
        <span style="color:var(--qc-foreground);"><?= Template::escape($title) ?></span>
    </nav>

    <!-- Article Header -->
    <div data-aos="fade-up">
        <?php if (!empty($article['category'])): ?>
        <span class="qc-tag-seal" style="margin-bottom:16px;display:inline-block;">
            <?= Template::escape($article['category']) ?>
        </span>
        <?php endif; ?>
        <h1 class="qc-serif"
            style="font-size:clamp(28px,4vw,40px);font-weight:700;line-height:1.25;letter-spacing:0.02em;margin-bottom:24px;color:var(--qc-foreground);">
            <?= Template::escape($title) ?>
        </h1>
    </div>

    <!-- Article Content -->
    <article class="article-content" data-aos="fade-up">
        <?= Template::markdown($content) ?>
    </article>

    <!-- Navigation -->
    <div class="mt-16 pt-8 border-t" style="border-color:var(--qc-border);" data-aos="fade-up">
        <a class="qc-underline qc-sans"
           style="font-size:14px;color:var(--qc-secondary);"
           href="/knowledge/stage/<?= $stageId ?>">← 返回列表</a>
    </div>
</div>
