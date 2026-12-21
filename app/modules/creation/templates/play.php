<div class="max-w-5xl mx-auto px-6 py-16 md:py-20">
    <div data-aos="fade-up" style="margin-bottom:24px;">
        <a href="/creation" class="qc-underline qc-sans" style="font-size:13px;color:var(--qc-muted-foreground);display:inline-flex;align-items:center;gap:6px;">
            <i data-lucide="arrow-left" style="width:14px;height:14px;"></i> 返回创作列表
        </a>
    </div>

    <div data-aos="fade-up">
        <h1 class="qc-h2"><?= Template::escape($meta['title'] ?? '未命名作品') ?></h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <?php if (!empty($meta['description'])): ?>
        <p class="qc-sans" style="font-size:15px;color:var(--qc-secondary);line-height:1.8;max-width:680px;">
            <?= Template::escape($meta['description']) ?>
        </p>
        <?php endif; ?>
    </div>

    <?php if (empty($meta['exists'])): ?>
    <div class="glow-card" style="margin-top:36px;padding:60px 24px;text-align:center;">
        <i data-lucide="alert-circle" style="width:36px;height:36px;color:var(--qc-primary);margin-bottom:12px;"></i>
        <p class="qc-serif" style="font-size:18px;color:var(--qc-foreground);margin-bottom:4px;">视频文件缺失</p>
        <p class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);">请检查 data/creation/mv/ 目录</p>
    </div>
    <?php else: ?>
    <div style="margin-top:36px;background:#1c1917;border-radius:var(--qc-radius-md);overflow:hidden;box-shadow:0 8px 32px -8px rgba(0,0,0,0.25);" data-aos="fade-up">
        <video controls
               preload="metadata"
               style="width:100%;display:block;max-height:72vh;background:#1c1917;">
            <source src="/creation/stream/<?= urlencode($slug) ?>" type="video/mp4">
            您的浏览器不支持视频播放。
        </video>
    </div>

    <div class="qc-mono" style="margin-top:20px;font-size:12px;color:var(--qc-muted-foreground);display:flex;flex-wrap:wrap;gap:14px;letter-spacing:0.04em;">
        <?php if (!empty($meta['duration'])): ?>
        <span><i data-lucide="clock" style="width:12px;height:12px;display:inline;vertical-align:middle;margin-right:4px;"></i><?= Template::escape($meta['duration']) ?></span>
        <?php endif; ?>
        <?php if (!empty($meta['created_at'])): ?>
        <span><i data-lucide="calendar" style="width:12px;height:12px;display:inline;vertical-align:middle;margin-right:4px;"></i><?= date('Y.m.d', strtotime($meta['created_at'])) ?></span>
        <?php endif; ?>
        <?php if (!empty($meta['size'])): ?>
        <span><i data-lucide="database" style="width:12px;height:12px;display:inline;vertical-align:middle;margin-right:4px;"></i><?= number_format($meta['size'] / 1048576, 1) ?> MB</span>
        <?php endif; ?>
        <span><i data-lucide="film" style="width:12px;height:12px;display:inline;vertical-align:middle;margin-right:4px;"></i>MP4 · H.264</span>
    </div>
    <?php endif; ?>
</div>
