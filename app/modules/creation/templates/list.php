<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <div data-aos="fade-up">
        <div class="qc-num">CREATION</div>
        <h1 class="qc-h2">创作</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">音乐 MV · 影像创作</p>
    </div>

    <?php if (!empty($items)): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8" style="margin-top:48px;">
        <?php foreach ($items as $item): ?>
        <div data-aos="fade-up">
            <?php if (!empty($item['exists']) && !empty($item['slug'])): ?>
            <a href="/creation/play/<?= urlencode($item['slug']) ?>" class="block" style="text-decoration:none;color:inherit;">
                <div class="glow-card" style="overflow:hidden;">
                    <div style="position:relative;aspect-ratio:16/9;background:#1c1917;display:flex;align-items:center;justify-content:center;">
                        <video preload="metadata"
                               src="/creation/stream/<?= urlencode($item['slug']) ?>#t=0.1"
                               style="width:100%;height:100%;object-fit:cover;"
                               muted></video>
                        <div style="position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,0.6),transparent 50%);display:flex;align-items:flex-end;justify-content:center;padding-bottom:16px;">
                            <div style="width:56px;height:56px;border-radius:50%;background:rgba(159,18,57,0.95);display:flex;align-items:center;justify-content:center;">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="white"><polygon points="6 4 20 12 6 20 6 4"/></svg>
                            </div>
                        </div>
                    </div>
                    <div style="padding:20px 22px;">
                        <h3 class="qc-serif" style="font-size:18px;font-weight:600;color:var(--qc-foreground);margin-bottom:6px;">
                            <?= Template::escape($item['title'] ?? '') ?>
                        </h3>
                        <?php if (!empty($item['description'])): ?>
                        <p class="qc-sans" style="font-size:13px;color:var(--qc-muted-foreground);line-height:1.7;margin-bottom:10px;">
                            <?= Template::escape($item['description']) ?>
                        </p>
                        <?php endif; ?>
                        <div class="qc-mono" style="font-size:11px;color:var(--qc-muted-foreground);display:flex;gap:14px;letter-spacing:0.04em;">
                            <?php if (!empty($item['duration'])): ?>
                            <span><?= Template::escape($item['duration']) ?></span>
                            <?php endif; ?>
                            <?php if (!empty($item['size'])): ?>
                            <span><?= number_format($item['size'] / 1048576, 1) ?> MB</span>
                            <?php endif; ?>
                            <?php if (!empty($item['created_at'])): ?>
                            <span><?= date('Y.m.d', strtotime($item['created_at'])) ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </a>
            <?php else: ?>
            <div class="glow-card" style="padding:48px 24px;text-align:center;">
                <i data-lucide="film" style="width:32px;height:32px;color:var(--qc-muted-foreground);opacity:.5;margin-bottom:12px;"></i>
                <p class="qc-serif" style="font-size:18px;color:var(--qc-foreground);margin-bottom:4px;">
                    <?= Template::escape($item['title'] ?? '') ?>
                </p>
                <p class="qc-mono" style="font-size:12px;color:var(--qc-primary);">文件缺失</p>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:80px 20px;" data-aos="fade-up">
        <p class="qc-serif" style="font-size:22px;color:var(--qc-foreground);margin-bottom:8px;">还没有作品</p>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">作品正在创作中</p>
    </div>
    <?php endif; ?>
</div>
