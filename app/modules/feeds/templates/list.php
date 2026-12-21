<div class="max-w-4xl mx-auto px-6 py-16 md:py-24">
    <div data-aos="fade-up">
        <div class="qc-num">FEEDS</div>
        <h1 class="qc-h2">动态聚合</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:15px;color:var(--qc-secondary);line-height:1.8;">
            外部数据源聚合 · 源在后台配置 · TTL 缓存 ·
            <a href="/admin/feeds/sources" class="qc-underline" style="color:var(--qc-primary);">管理数据源</a>
        </p>
    </div>

    <?php if (!empty($groups)): ?>
    <div style="margin-top:44px;">
        <?php foreach ($groups as $i => $group): ?>
        <section data-aos="fade-up" style="margin-bottom:44px;">
            <h2 class="qc-serif" style="font-size:18px;font-weight:600;color:var(--qc-secondary);margin-bottom:16px;">
                <?= Template::escape($group['name']) ?>
                <span class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);font-weight:400;">(<?= count($group['items']) ?>)</span>
            </h2>
            <div style="height:1px;background:var(--qc-border);margin-bottom:20px;"></div>
            <div class="qc-divide">
                <?php foreach (array_slice($group['items'], 0, 30) as $item): ?>
                <?php if ($item['title'] === '') continue; ?>
                <a href="<?= Template::escape($item['url'] ?: '#') ?>" target="_blank" rel="noopener"
                   class="qc-row-hover block py-3.5" style="text-decoration:none;color:inherit;">
                    <div class="qc-sans" style="font-size:14px;color:var(--qc-foreground);line-height:1.6;">
                        <?= Template::escape($item['title']) ?>
                    </div>
                </a>
                <?php endforeach; ?>
                <?php if (count($group['items']) > 30): ?>
                <p class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);padding:12px 0;">
                    仅显示前 30 条 · 共 <?= count($group['items']) ?> 条
                </p>
                <?php endif; ?>
            </div>
        </section>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:64px 20px;" data-aos="fade-up">
        <p class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:8px;">还没有数据源</p>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">
            在后台「数据源管理」添加外部 JSON 接口,此处即聚合展示
        </p>
    </div>
    <?php endif; ?>
</div>
