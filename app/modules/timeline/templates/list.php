<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <!-- 页面头 -->
    <div data-aos="fade-up">
        <div class="qc-num">TIMELINE</div>
        <h1 class="qc-h2">时间线</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">记录每一个重要时刻</p>
    </div>

    <?php if (!empty($items)): ?>
    <div class="qc-timeline mt-12" data-aos="fade-up">
        <?php foreach ($items as $item): ?>
        <?php $type = $item['type'] ?? 'note'; ?>
        <div class="qc-timeline-item relative pl-8 pb-8 last:pb-0">
            <span class="qc-timeline-dot"></span>
            <div class="flex items-center gap-3 mb-2">
                <time class="qc-mono" style="font-size:13px;color:var(--qc-muted-foreground);"><?= Template::escape($item['date'] ?? '') ?></time>
                <?php if ($type === 'milestone'): ?>
                <span class="qc-tag-seal">里程碑</span>
                <?php elseif ($type === 'event'): ?>
                <span class="qc-tag-seal">事件</span>
                <?php endif; ?>
            </div>
            <h3 class="qc-serif" style="font-size:18px;font-weight:600;color:var(--qc-foreground);"><?= Template::escape($item['title']) ?></h3>
            <?php if (!empty($item['content'])): ?>
            <p class="qc-sans mt-2" style="font-size:14px;color:var(--qc-muted-foreground);line-height:1.7;"><?= nl2br(Template::escape($item['content'])) ?></p>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-20" data-aos="fade-up">
        <h3 class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:8px;">还没有动态</h3>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">记录你的第一条动态吧</p>
    </div>
    <?php endif; ?>
</div>
