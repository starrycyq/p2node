<?php
/**
 * 暖刊主题 · 首页内容模板
 * 温暖杂志风(温暖米色 / 焦糖棕 / Georgia 衬线大字)
 *
 * 本文件为内容片段,会被 layout.php 包裹。
 * 可用变量:
 *   - $title (string)
 *   - $site (array): name / description
 *   - $posts (array): 最新 3 篇博客(id/title/content/created_at/tags/series)
 *   - $portfolioItems (array): 4 个作品(title/description/image/url)
 *   - $links (array): 6 个友链(title/url/description)
 *   - $timelineItems (array): 5 条时间线(title/date/content/type)
 *   - $albums (array) / $files (array) / $navModules (array)
 */
?>

<!-- ===== Hero 区(杂志式封面) ===== -->
<section class="relative hero-gradient" data-aos="fade-up">
    <div class="mx-auto px-6 relative" style="max-width:1200px;padding-top:120px;padding-bottom:120px;">
        <div class="flex items-start justify-between gap-12">
            <!-- 左侧编辑式 -->
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-3" style="margin-bottom:20px;">
                    <span class="mg-eyebrow">Featured</span>
                    <span style="width:32px;height:1px;background:var(--mg-border);"></span>
                    <span class="mg-mono" style="font-size:12px;color:var(--mg-muted-foreground);letter-spacing:0.1em;">
                        N° <?= date('Y') ?> · 暖刊
                    </span>
                </div>

                <h1 class="mg-h1" style="margin-top:8px;">
                    <?= Template::escape($site['name'] ?? '暖刊') ?>
                </h1>

                <p class="mg-lead" style="max-width:560px;margin-top:24px;">
                    <?= Template::escape($site['description'] ?? '') ?>
                </p>

                <div class="flex flex-wrap items-center gap-4" style="margin-top:40px;">
                    <a class="mg-cta" href="/blog">
                        阅读博客
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </a>
                    <a class="mg-cta-outline" href="/about">关于</a>
                </div>
            </div>

            <!-- 右侧棕色印章 -->
            <div class="hidden md:block flex-shrink-0" style="padding-top:32px;">
                <span class="mg-seal" style="width:96px;height:96px;font-size:48px;transform:rotate(-6deg);box-shadow:var(--mg-shadow-md);">暖</span>
            </div>
        </div>
    </div>
</section>

<!-- ===== 栏目 1:最新文章 ===== -->
<?php if (!empty($posts)): ?>
<section data-aos="fade-up" style="padding-top:80px;padding-bottom:80px;">
    <div class="mx-auto px-6" style="max-width:1200px;">
        <div class="flex items-end justify-between gap-6">
            <div>
                <span class="mg-num">N° 01</span>
                <h2 class="mg-h2" style="margin-top:8px;">最新文章</h2>
            </div>
            <a class="mg-underline mg-sans" href="/blog" style="font-size:14px;color:var(--mg-secondary);">查看全部 →</a>
        </div>
        <hr class="mg-divider" style="margin:16px 0 32px;">

        <div class="mg-divide">
            <?php foreach ($posts as $post): ?>
            <a class="mg-row-hover block" style="padding-top:24px;padding-bottom:24px;text-decoration:none;" href="/blog/<?= Template::escape($post['id']) ?>">
                <div class="flex items-start justify-between gap-6">
                    <div class="flex-1 min-w-0">
                        <div class="mg-byline">
                            <span><?= Template::escape($post['created_at']) ?></span>
                            <?php if (!empty($post['series'])): ?>
                            <span class="mg-byline-sep">·</span>
                            <span><?= Template::escape($post['series']) ?></span>
                            <?php endif; ?>
                        </div>
                        <h3 class="mg-serif mg-row-title" style="font-size:20px;font-weight:700;color:var(--mg-foreground);margin-top:8px;line-height:1.3;">
                            <?= Template::escape($post['title']) ?>
                        </h3>
                        <p class="mg-lead" style="font-size:14px;margin-top:8px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                            <?= Template::escape(Template::excerpt($post['content'], 120)) ?>
                        </p>
                        <?php if (!empty($post['tags'])): ?>
                        <div class="flex flex-wrap gap-2" style="margin-top:12px;">
                            <?php foreach ($post['tags'] as $tag): ?>
                            <span class="mg-tag"><?= Template::escape($tag) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <span class="mg-row-arrow mg-sans" style="color:var(--mg-primary);font-size:20px;line-height:1.4;">→</span>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== 栏目 2:作品集 ===== -->
<?php if (!empty($portfolioItems)): ?>
<section data-aos="fade-up" class="hero-gradient" style="padding-top:80px;padding-bottom:80px;">
    <div class="mx-auto px-6 relative" style="max-width:1200px;">
        <div class="flex items-end justify-between gap-6">
            <div>
                <span class="mg-num">N° 02</span>
                <h2 class="mg-h2" style="margin-top:8px;">作品集</h2>
            </div>
            <a class="mg-underline mg-sans" href="/portfolio" style="font-size:14px;color:var(--mg-secondary);">查看全部 →</a>
        </div>
        <hr class="mg-divider" style="margin:16px 0 32px;">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($portfolioItems as $item): ?>
            <a href="<?= Template::escape($item['url'] ?? '#') ?>" target="_blank" rel="noopener"
               class="mg-card mg-row-hover block"
               style="overflow:hidden;text-decoration:none;">
                <?php if (!empty($item['image'])): ?>
                <div class="aspect-[4/3] overflow-hidden" style="background:var(--mg-muted);">
                    <img src="<?= Template::escape($item['image']) ?>" alt="<?= Template::escape($item['title']) ?>" class="w-full h-full object-cover" loading="lazy">
                </div>
                <?php endif; ?>
                <div class="p-5">
                    <h3 class="mg-serif mg-row-title" style="font-size:16px;font-weight:700;color:var(--mg-foreground);line-height:1.3;">
                        <?= Template::escape($item['title']) ?>
                    </h3>
                    <p class="mg-sans" style="font-size:13px;color:var(--mg-muted-foreground);margin-top:8px;line-height:1.6;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                        <?= Template::escape($item['description'] ?? '') ?>
                    </p>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== 栏目 3:时间线 ===== -->
<?php if (!empty($timelineItems)): ?>
<section data-aos="fade-up" style="padding-top:80px;padding-bottom:80px;">
    <div class="mx-auto px-6" style="max-width:1200px;">
        <div class="flex items-end justify-between gap-6">
            <div>
                <span class="mg-num">N° 03</span>
                <h2 class="mg-h2" style="margin-top:8px;">时间线</h2>
            </div>
            <a class="mg-underline mg-sans" href="/timeline" style="font-size:14px;color:var(--mg-secondary);">查看全部 →</a>
        </div>
        <hr class="mg-divider" style="margin:16px 0 32px;">

        <div class="mg-timeline">
            <?php foreach ($timelineItems as $item): ?>
            <div class="relative" style="padding-bottom:32px;">
                <span class="mg-timeline-dot"></span>
                <div class="mg-mono" style="font-size:13px;color:var(--mg-muted-foreground);letter-spacing:0.05em;">
                    <?= Template::escape($item['date'] ?? '') ?>
                </div>
                <h3 class="mg-serif" style="font-size:18px;font-weight:700;color:var(--mg-foreground);margin-top:4px;line-height:1.3;">
                    <?= Template::escape($item['title'] ?? '') ?>
                </h3>
                <?php if (!empty($item['content'])): ?>
                <p class="mg-sans" style="font-size:14px;color:var(--mg-secondary);margin-top:6px;line-height:1.7;">
                    <?= Template::escape($item['content']) ?>
                </p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== 栏目 4:友情链接 ===== -->
<?php if (!empty($links)): ?>
<section data-aos="fade-up" class="hero-gradient" style="padding-top:80px;padding-bottom:80px;">
    <div class="mx-auto px-6 relative" style="max-width:1200px;">
        <div class="flex items-end justify-between gap-6">
            <div>
                <span class="mg-num">N° 04</span>
                <h2 class="mg-h2" style="margin-top:8px;">友情链接</h2>
            </div>
            <a class="mg-underline mg-sans" href="/links" style="font-size:14px;color:var(--mg-secondary);">查看全部 →</a>
        </div>
        <hr class="mg-divider" style="margin:16px 0 32px;">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-6 mg-divide md:[&>*]:border-t-0 md:[&>*]:border-none">
            <?php foreach ($links as $link): ?>
            <a class="mg-row-hover block" style="padding:16px 0;text-decoration:none;border-top:1px solid var(--mg-border);" href="<?= Template::escape($link['url'] ?? '#') ?>" target="_blank" rel="noopener">
                <div class="flex items-start gap-3">
                    <span class="mg-serif" style="font-size:14px;line-height:1.4;color:var(--mg-primary);">◆</span>
                    <div class="flex-1 min-w-0">
                        <h3 class="mg-serif mg-row-title" style="font-size:16px;font-weight:700;color:var(--mg-foreground);">
                            <?= Template::escape($link['title']) ?>
                        </h3>
                        <?php if (!empty($link['description'])): ?>
                        <p class="mg-sans" style="font-size:13px;color:var(--mg-muted-foreground);margin-top:4px;line-height:1.6;">
                            <?= Template::escape($link['description']) ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== 栏目 5:文件分享 ===== -->
<?php if (!empty($files)): ?>
<section data-aos="fade-up" style="padding-top:80px;padding-bottom:96px;">
    <div class="mx-auto px-6" style="max-width:1200px;">
        <div class="flex items-end justify-between gap-6">
            <div>
                <span class="mg-num">N° 05</span>
                <h2 class="mg-h2" style="margin-top:8px;">文件分享</h2>
            </div>
            <a class="mg-underline mg-sans" href="/files" style="font-size:14px;color:var(--mg-secondary);">全部文件 →</a>
        </div>
        <hr class="mg-divider" style="margin:16px 0 32px;">

        <div class="mg-divide">
            <?php foreach ($files as $file): ?>
            <div class="flex items-center justify-between gap-6 mg-row-hover" style="padding-top:20px;padding-bottom:20px;">
                <div class="mg-mono mg-serif" style="font-size:14px;color:var(--mg-foreground);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <?= Template::escape($file) ?>
                </div>
                <a class="mg-underline mg-sans flex-shrink-0" style="font-size:14px;color:var(--mg-primary);" href="/files/download/<?= urlencode($file) ?>">下载 →</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
