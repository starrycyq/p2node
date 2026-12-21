<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm qc-mono mb-12"
         style="color:var(--qc-muted-foreground);"
         data-aos="fade-up">
        <a href="/" class="qc-underline">首页</a>
        <span>/</span>
        <a href="/knowledge" class="qc-underline">知识库</a>
        <span>/</span>
        <span style="color:var(--qc-foreground);"><?= Template::escape($stage['name']) ?></span>
    </nav>

    <!-- Stage Header -->
    <div data-aos="fade-up">
        <div class="qc-num">STAGE 0<?= $stage['id'] ?></div>
        <h1 class="qc-h2"><?= Template::escape($stage['name']) ?></h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);line-height:1.7;max-width:720px;">
            <?= Template::escape($stage['desc']) ?>
        </p>
    </div>

    <?php if (!empty($grouped)): ?>
        <?php foreach ($grouped as $cat => $catArticles): ?>
        <section data-aos="fade-up">
            <?php if ($cat): ?>
            <h2 class="qc-serif"
                style="font-size:18px;font-weight:600;color:var(--qc-secondary);margin-top:48px;margin-bottom:0;letter-spacing:0.02em;">
                <?= Template::escape($cat) ?>
                <span class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);margin-left:8px;">(<?= count($catArticles) ?>)</span>
            </h2>
            <div style="height:1px;background:var(--qc-border);margin-bottom:0;"></div>
            <?php endif; ?>

            <div class="qc-divide">
                <?php foreach ($catArticles as $article): ?>
                <a class="qc-row-hover block py-4"
                   href="/knowledge/article/<?= $stage['id'] ?>/<?= $article['id'] ?>">
                    <div class="flex items-baseline justify-between gap-6">
                        <h3 class="qc-row-title qc-serif"
                            style="font-size:16px;font-weight:500;line-height:1.5;">
                            <?= Template::escape($article['title']) ?>
                        </h3>
                        <?php if (!empty($article['date'])): ?>
                        <span class="qc-mono whitespace-nowrap"
                              style="font-size:12px;color:var(--qc-muted-foreground);letter-spacing:0.05em;">
                            <?= Template::escape($article['date']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>

    <?php else: ?>
    <div class="text-center py-20" data-aos="fade-up">
        <p class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:8px;">暂无文章</p>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">该阶段内容正在整理中</p>
    </div>
    <?php endif; ?>

    <!-- Back -->
    <div class="mt-16" data-aos="fade-up">
        <a class="qc-underline qc-sans"
           style="font-size:14px;color:var(--qc-secondary);"
           href="/knowledge">← 返回知识库</a>
    </div>
</div>
