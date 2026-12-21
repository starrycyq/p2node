<div class="max-w-5xl mx-auto px-6 py-16">
    <nav class="flex items-center gap-2 text-sm qc-mono mb-12" style="color:var(--qc-muted-foreground);" data-aos="fade-up">
        <a href="/" class="qc-underline" style="color:var(--qc-secondary);">首页</a>
        <span style="color:var(--qc-border);">/</span>
        <a href="/gallery" class="qc-underline" style="color:var(--qc-secondary);">相册</a>
        <span style="color:var(--qc-border);">/</span>
        <span style="color:var(--qc-foreground);"><?= Template::escape($album['title']) ?></span>
    </nav>

    <div data-aos="fade-up">
        <div class="qc-num">ALBUM</div>
        <h1 class="qc-h2"><?= Template::escape($album['title']) ?></h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <?php if (!empty($album['description'])): ?>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);line-height:1.7;"><?= Template::escape($album['description']) ?></p>
        <?php endif; ?>
    </div>

    <?php if (!empty($album['images'])): ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:4px;margin-top:48px;" data-aos="fade-up">
        <?php foreach ($album['images'] as $img): ?>
        <div style="aspect-ratio:1;overflow:hidden;background:var(--qc-muted);cursor:pointer;transition:opacity 0.3s;" onmouseover="this.style.opacity='0.85'" onmouseout="this.style.opacity='1'">
            <img src="<?= Template::escape(is_array($img) ? $img['url'] ?? '' : $img) ?>" alt="" style="width:100%;height:100%;object-fit:cover;transition:transform 0.4s;" loading="lazy" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:80px 20px;margin-top:48px;" data-aos="fade-up">
        <p class="qc-serif" style="font-size:22px;color:var(--qc-foreground);margin-bottom:8px;">这个相册还没有照片</p>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">稍后再来看看吧</p>
    </div>
    <?php endif; ?>

    <div style="margin-top:64px;" data-aos="fade-up">
        <a class="qc-underline qc-sans" style="font-size:14px;color:var(--qc-secondary);" href="/gallery">← 返回相册</a>
    </div>
</div>
