<?php
/** @var array $items */
$readable = array_values(array_filter($items, fn($i) => !empty($i['exists'])));
?>
<div class="max-w-3xl mx-auto px-6 py-16 md:py-24">
    <div data-aos="fade-up">
        <div class="qc-num">READING</div>
        <h1 class="qc-h2">学习</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:15px;line-height:1.8;color:var(--qc-secondary);">
            经典文集,逐卷读原典。点开即进入全屏阅读,目录、字号与进度都会记住。
        </p>
    </div>

    <?php if (!empty($readable)): ?>
    <div class="qc-divide" style="margin-top:44px;">
        <?php foreach ($readable as $i => $item): ?>
        <a href="/reading/view/<?= urlencode($item['slug']) ?>"
           class="qc-row-hover"
           style="display:grid;grid-template-columns:44px 1fr auto;gap:20px;align-items:start;padding:28px 0;text-decoration:none;color:inherit;"
           data-aos="fade-up">
            <span class="qc-mono" style="font-size:11px;letter-spacing:0.1em;color:var(--qc-primary);padding-top:6px;">
                <?= str_pad($i + 1, 2, '0', STR_PAD_LEFT) ?>
            </span>
            <div style="min-width:0;">
                <h3 class="qc-row-title qc-serif" style="font-size:24px;font-weight:600;line-height:1.3;color:var(--qc-foreground);margin:0 0 8px;">
                    <?= Template::escape($item['title'] ?? '') ?>
                </h3>
                <div class="qc-mono" style="font-size:11px;letter-spacing:0.06em;color:var(--qc-muted-foreground);margin-bottom:12px;">
                    <?= Template::escape($item['author'] ?? '') ?><?php if (!empty($item['volumes'])): ?>
                    <span style="color:var(--qc-border);"> · </span><?= (int)$item['volumes'] ?> 卷<?php endif; ?><?php if (!empty($item['file_count']) && (int)$item['file_count'] > (int)($item['volumes'] ?? 0)): ?>
                    <span style="color:var(--qc-border);"> · </span><?= (int)$item['file_count'] ?> 篇目<?php endif; ?>
                </div>
                <?php if (!empty($item['description'])): ?>
                <p class="qc-sans" style="font-size:14px;line-height:1.85;color:var(--qc-muted-foreground);margin:0;">
                    <?= Template::escape($item['description']) ?>
                </p>
                <?php endif; ?>
            </div>
            <span class="qc-row-arrow qc-mono" style="color:var(--qc-primary);padding-top:6px;">→</span>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="padding:64px 0 0;" data-aos="fade-up">
        <p class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:6px;">文集尚在整理</p>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">可在线阅读的文集即将在此列出。</p>
    </div>
    <?php endif; ?>
</div>
