<?php
/**
 * QingCheng 主题 · 首页内容模板
 * 东方人文编辑风(宣纸留白 / 宋体大字 / 朱砂点睛)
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

<!-- ===== Hero 区(宣纸留白编辑式) ===== -->
<section class="relative" style="background:var(--qc-background);" data-aos="fade-up">
    <div class="mx-auto px-6" style="max-width:1200px;padding-top:128px;padding-bottom:128px;">
        <div class="flex items-start justify-between gap-12">
            <!-- 左侧编辑式 -->
            <div class="flex-1 min-w-0">
                <div class="qc-mono" style="font-size:13px;letter-spacing:0.1em;color:var(--qc-muted-foreground);">
                    <?= Template::escape($site['name'] ?? 'P2Node') ?>
                </div>
                <div style="width:48px;height:1px;background:var(--qc-primary);margin-top:12px;"></div>

                <h1 class="qc-serif" style="font-size:clamp(40px,6vw,80px);font-weight:700;line-height:1.15;letter-spacing:0.02em;color:var(--qc-foreground);margin-top:32px;">
                    <?= Template::escape($site['name'] ?? 'P2Node') ?>
                </h1>

                <p class="qc-sans" style="font-size:18px;color:var(--qc-secondary);max-width:480px;margin-top:24px;line-height:1.7;">
                    <?= Template::escape($site['description'] ?? '') ?>
                </p>

                <div class="flex flex-wrap items-center gap-6" style="margin-top:40px;">
                    <a class="qc-cta-solid" href="/blog">阅读博客</a>
                    <a class="qc-underline qc-sans" href="/about" style="font-size:15px;color:var(--qc-secondary);">关于 →</a>
                </div>
            </div>

            <!-- 右侧朱砂大印章 -->
            <div class="hidden md:block flex-shrink-0" style="padding-top:48px;">
                <span class="qc-seal" aria-hidden="true"><?= Template::escape($theme['brand_char'] ?? mb_substr($site['name'] ?? 'P', 0, 1)) ?></span>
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
                <div class="qc-num">N° 01</div>
                <h2 class="qc-h2" style="margin-top:8px;">最新文章</h2>
            </div>
            <a class="qc-underline qc-sans" href="/blog" style="font-size:14px;color:var(--qc-secondary);">查看全部 →</a>
        </div>
        <div style="height:1px;background:var(--qc-border);margin-top:16px;margin-bottom:40px;"></div>

        <div class="qc-divide">
            <?php foreach ($posts as $post): ?>
            <a class="qc-row-hover block" style="padding-top:24px;padding-bottom:24px;text-decoration:none;" href="/blog/<?= Template::escape($post['id']) ?>">
                <div class="flex items-start justify-between gap-6">
                    <div class="flex-1 min-w-0">
                        <div class="qc-mono" style="font-size:14px;color:var(--qc-muted-foreground);"><?= Template::escape($post['created_at']) ?></div>
                        <h3 class="qc-row-title qc-serif" style="font-size:22px;font-weight:600;color:var(--qc-foreground);margin-top:8px;line-height:1.3;">
                            <?= Template::escape($post['title']) ?>
                        </h3>
                    </div>
                    <span class="qc-row-arrow qc-sans" style="color:var(--qc-primary);font-size:20px;line-height:1.4;">→</span>
                </div>
                <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);margin-top:8px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <?= Template::escape(Template::excerpt($post['content'], 120)) ?>
                </p>
                <?php if (!empty($post['tags'])): ?>
                <div class="flex flex-wrap gap-2" style="margin-top:12px;">
                    <?php foreach ($post['tags'] as $tag): ?>
                    <span class="qc-tag-seal"><?= Template::escape($tag) ?></span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ===== 栏目 2:作品集 ===== -->
<?php if (!empty($portfolioItems)): ?>
<section data-aos="fade-up" style="padding-top:80px;padding-bottom:80px;background:var(--qc-background);">
    <div class="mx-auto px-6" style="max-width:1200px;">
        <div class="flex items-end justify-between gap-6">
            <div>
                <div class="qc-num">N° 02</div>
                <h2 class="qc-h2" style="margin-top:8px;">作品集</h2>
            </div>
            <a class="qc-underline qc-sans" href="/portfolio" style="font-size:14px;color:var(--qc-secondary);">查看全部 →</a>
        </div>
        <div style="height:1px;background:var(--qc-border);margin-top:16px;margin-bottom:40px;"></div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($portfolioItems as $item): ?>
            <a href="<?= Template::escape($item['url'] ?? '#') ?>" target="_blank" rel="noopener"
               class="qc-row-hover block"
               style="background:var(--qc-card);border:1px solid var(--qc-border);border-radius:var(--qc-radius-md);overflow:hidden;text-decoration:none;transition:border-color 160ms cubic-bezier(.2,.8,.2,1);">
                <?php if (!empty($item['image'])): ?>
                <div class="aspect-[4/3] overflow-hidden" style="background:var(--qc-muted);">
                    <img src="<?= Template::escape($item['image']) ?>" alt="<?= Template::escape($item['title']) ?>" class="w-full h-full object-cover" loading="lazy">
                </div>
                <?php endif; ?>
                <div class="p-5">
                    <h3 class="qc-row-title qc-serif" style="font-size:16px;font-weight:600;color:var(--qc-foreground);">
                        <?= Template::escape($item['title']) ?>
                    </h3>
                    <p class="qc-sans" style="font-size:13px;color:var(--qc-muted-foreground);margin-top:8px;line-height:1.6;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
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
                <div class="qc-num">N° 03</div>
                <h2 class="qc-h2" style="margin-top:8px;">时间线</h2>
            </div>
            <a class="qc-underline qc-sans" href="/timeline" style="font-size:14px;color:var(--qc-secondary);">查看全部 →</a>
        </div>
        <div style="height:1px;background:var(--qc-border);margin-top:16px;margin-bottom:40px;"></div>

        <div class="qc-timeline">
            <?php foreach ($timelineItems as $item): ?>
            <div class="relative" style="padding-bottom:32px;">
                <span class="qc-timeline-dot"></span>
                <div class="qc-mono" style="font-size:14px;color:var(--qc-muted-foreground);">
                    <?= Template::escape($item['date'] ?? '') ?>
                </div>
                <h3 class="qc-serif" style="font-size:18px;font-weight:600;color:var(--qc-foreground);margin-top:4px;">
                    <?= Template::escape($item['title'] ?? '') ?>
                </h3>
                <?php if (!empty($item['content'])): ?>
                <p class="qc-sans" style="font-size:14px;color:var(--qc-secondary);margin-top:6px;line-height:1.7;">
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
<section data-aos="fade-up" style="padding-top:80px;padding-bottom:80px;background:var(--qc-background);">
    <div class="mx-auto px-6" style="max-width:1200px;">
        <div class="flex items-end justify-between gap-6">
            <div>
                <div class="qc-num">N° 04</div>
                <h2 class="qc-h2" style="margin-top:8px;">友情链接</h2>
            </div>
            <a class="qc-underline qc-sans" href="/links" style="font-size:14px;color:var(--qc-secondary);">查看全部 →</a>
        </div>
        <div style="height:1px;background:var(--qc-border);margin-top:16px;margin-bottom:40px;"></div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-x-8 gap-y-6 qc-divide md:[&>*]:border-t-0 md:[&>*]:border-none">
            <?php foreach ($links as $link): ?>
            <a class="qc-row-hover block" style="padding:16px 0;text-decoration:none;border-top:1px solid var(--qc-border);" href="<?= Template::escape($link['url'] ?? '#') ?>" target="_blank" rel="noopener">
                <div class="flex items-start gap-3">
                    <span class="qc-row-icon qc-serif" style="font-size:14px;line-height:1.4;">◆</span>
                    <div class="flex-1 min-w-0">
                        <h3 class="qc-row-title qc-serif" style="font-size:16px;font-weight:600;color:var(--qc-foreground);">
                            <?= Template::escape($link['title']) ?>
                        </h3>
                        <?php if (!empty($link['description'])): ?>
                        <p class="qc-sans" style="font-size:13px;color:var(--qc-muted-foreground);margin-top:4px;line-height:1.6;">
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
                <div class="qc-num">N° 05</div>
                <h2 class="qc-h2" style="margin-top:8px;">文件分享</h2>
            </div>
            <a class="qc-underline qc-sans" href="/files" style="font-size:14px;color:var(--qc-secondary);">全部文件 →</a>
        </div>
        <div style="height:1px;background:var(--qc-border);margin-top:16px;margin-bottom:40px;"></div>

        <div class="qc-divide">
            <?php foreach ($files as $file): ?>
            <div class="flex items-center justify-between gap-6" style="padding-top:20px;padding-bottom:20px;">
                <div class="qc-mono" style="font-size:14px;color:var(--qc-foreground);overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <?= Template::escape($file) ?>
                </div>
                <a class="qc-underline qc-sans flex-shrink-0" style="font-size:14px;color:var(--qc-secondary);" href="/files/download/<?= urlencode($file) ?>">下载 →</a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
