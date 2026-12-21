<div class="max-w-3xl mx-auto px-6 py-16 md:py-24">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm qc-mono mb-12" style="color:var(--qc-muted-foreground);letter-spacing:0.05em;" data-aos="fade-up">
        <a href="/" class="qc-underline" style="color:var(--qc-secondary);">首页</a>
        <span style="color:var(--qc-border);">/</span>
        <a href="/blog" class="qc-underline" style="color:var(--qc-secondary);">博客</a>
        <span style="color:var(--qc-border);">/</span>
        <span style="color:var(--qc-foreground);"><?= Template::escape($post['title']) ?></span>
    </nav>

    <!-- Article -->
    <article class="article-content" data-aos="fade-up">
        <?php if (!empty($post['series'])): ?>
        <?php
        $seriesInfo = null;
        foreach ($series as $s) {
            if ($s['id'] === $post['series']) {
                $seriesInfo = $s;
                break;
            }
        }
        ?>
        <?php if ($seriesInfo): ?>
        <div style="margin-bottom:16px;">
            <span class="qc-tag-seal"><?= Template::escape($seriesInfo['name']) ?></span>
        </div>
        <?php endif; ?>
        <?php endif; ?>

        <!-- Title -->
        <h1 class="qc-serif" style="font-size:clamp(28px,4vw,40px);font-weight:700;line-height:1.25;letter-spacing:0.02em;margin-bottom:24px;color:var(--qc-foreground);">
            <?= Template::escape($post['title']) ?>
        </h1>

        <!-- Meta -->
        <div class="flex items-center gap-6 flex-wrap pb-6 mb-10" style="border-bottom:1px solid var(--qc-border);">
            <?php
            $createdDate = explode(' ', $post['created_at'])[0];
            $createdDate = substr($createdDate, 0, 10);
            ?>
            <span class="qc-mono" style="font-size:13px;color:var(--qc-muted-foreground);"><?= Template::escape($createdDate) ?></span>
            <?php if (!empty($post['updated_at'])): ?>
            <?php
            $updatedDate = explode(' ', $post['updated_at'])[0];
            $updatedDate = substr($updatedDate, 0, 10);
            ?>
            <span class="qc-mono" style="font-size:13px;color:var(--qc-muted-foreground);">更新于 <?= Template::escape($updatedDate) ?></span>
            <?php endif; ?>
            <?php if (!empty($post['tags'])): ?>
            <div class="flex items-center gap-2 flex-wrap">
                <?php foreach ($post['tags'] as $tag): ?>
                <span class="qc-tag-seal" style="font-size:10px;"><?= Template::escape($tag) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Content -->
        <div class="article-content">
            <?= Template::markdown($post['content']) ?>
        </div>
    </article>

    <!-- Footer -->
    <div class="mt-16 pt-8 flex items-center justify-between" style="border-top:1px solid var(--qc-border);" data-aos="fade-up">
        <a href="/blog" class="qc-underline qc-sans" style="font-size:14px;color:var(--qc-secondary);">← 返回博客</a>
        <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
                class="qc-underline qc-sans"
                style="font-size:14px;color:var(--qc-secondary);background:none;border:none;cursor:pointer;">回到顶部 ↑</button>
    </div>
</div>
