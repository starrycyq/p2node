<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <!-- 页面头 -->
    <div data-aos="fade-up">
        <div class="qc-num">LINKS</div>
        <h1 class="qc-h2">链接</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">常用链接收藏</p>
    </div>

    <?php if (!empty($categories)): ?>
    <div class="mt-12 space-y-12">
        <?php foreach ($categories as $category => $items): ?>
        <section data-aos="fade-up">
            <h2 class="qc-serif" style="font-size:18px;font-weight:600;color:var(--qc-secondary);"><?= Template::escape($category) ?></h2>
            <div style="height:1px;background:var(--qc-border);margin-top:8px;margin-bottom:24px;"></div>
            <div class="qc-divide">
                <?php foreach ($items as $item): ?>
                <a href="<?= Template::escape($item['url']) ?>"
                   target="_blank"
                   rel="noopener"
                   class="qc-row-hover block py-4">
                    <div class="flex items-center gap-4">
                        <span class="qc-mono flex-shrink-0" style="color:var(--qc-primary);font-size:14px;">◆</span>
                        <div class="min-w-0 flex-1">
                            <div class="qc-row-title qc-serif" style="font-size:15px;font-weight:600;color:var(--qc-foreground);">
                                <?= Template::escape($item['title']) ?>
                            </div>
                            <?php if (!empty($item['description'])): ?>
                            <div class="qc-sans" style="font-size:13px;color:var(--qc-muted-foreground);margin-top:2px;">
                                <?= Template::escape($item['description']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <span class="qc-row-arrow qc-mono flex-shrink-0" style="color:var(--qc-primary);">→</span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-20" data-aos="fade-up">
        <h3 class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:8px;">还没有链接</h3>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">在后台添加你常访问的网站吧</p>
    </div>
    <?php endif; ?>
</div>
