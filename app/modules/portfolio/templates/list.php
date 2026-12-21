<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <!-- 页面头 -->
    <div data-aos="fade-up">
        <div class="qc-num">PORTFOLIO</div>
        <h1 class="qc-h2">作品集</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">项目与作品展示</p>
    </div>

    <?php if (!empty($items)): ?>
    <div class="qc-divide mt-12" data-aos="fade-up">
        <?php foreach ($items as $item): ?>
        <?php
            $hasUrl = !empty($item['url']);
            $rowTag = $hasUrl ? 'a' : 'div';
            $attrs = $hasUrl ? ' href="' . Template::escape($item['url']) . '" target="_blank" rel="noopener"' : '';
        ?>
        <<?= $rowTag ?><?= $attrs ?> class="qc-row-hover block py-6">
            <div class="flex items-start gap-6">
                <?php if (!empty($item['image'])): ?>
                <img src="<?= Template::escape($item['image']) ?>"
                     alt="<?= Template::escape($item['title']) ?>"
                     loading="lazy"
                     style="width:80px;height:60px;object-fit:cover;border:1px solid var(--qc-border);flex-shrink:0;">
                <?php endif; ?>
                <div class="min-w-0 flex-1">
                    <h3 class="qc-row-title qc-serif" style="font-size:20px;font-weight:600;color:var(--qc-foreground);">
                        <?= Template::escape($item['title']) ?>
                    </h3>
                    <?php if (!empty($item['description'])): ?>
                    <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);line-height:1.7;margin-top:6px;">
                        <?= Template::escape($item['description']) ?>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($item['tags'])): ?>
                    <div class="flex flex-wrap gap-2 mt-3">
                        <?php foreach ($item['tags'] as $tagItem): ?>
                        <span class="qc-tag-seal"><?= Template::escape($tagItem) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <?php if ($hasUrl): ?>
                <span class="qc-row-arrow qc-mono flex-shrink-0" style="color:var(--qc-primary);">→</span>
                <?php endif; ?>
            </div>
        </<?= $rowTag ?>>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-20" data-aos="fade-up">
        <h3 class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:8px;">还没有作品</h3>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">站长还没有展示作品,过段时间再来看看吧</p>
    </div>
    <?php endif; ?>
</div>
