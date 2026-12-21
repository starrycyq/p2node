<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <div data-aos="fade-up">
        <div class="qc-num">GALLERY</div>
        <h1 class="qc-h2">相册</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">用影像记录生活</p>
    </div>

    <?php if (!empty($albums)): ?>
    <div class="qc-divide" style="margin-top:48px;">
        <?php foreach ($albums as $album): ?>
        <a href="/gallery/<?= $album['id'] ?>" class="qc-row-hover" style="display:block;padding:24px 0;text-decoration:none;color:inherit;" data-aos="fade-up">
            <div style="display:flex;align-items:center;gap:24px;">
                <?php
                $imgs = array_slice($album['images'] ?? [], 0, 4);
                $hasImgs = !empty($imgs);
                ?>
                <?php if ($hasImgs): ?>
                <div style="width:160px;height:120px;flex-shrink:0;border:1px solid var(--qc-border);background:var(--qc-card);overflow:hidden;display:grid;<?= count($imgs) > 1 ? 'grid-template-columns:repeat(2,1fr);grid-template-rows:repeat(2,1fr);gap:1px;' : '' ?>">
                    <?php foreach ($imgs as $img): ?>
                    <div style="overflow:hidden;background:var(--qc-muted);">
                        <img src="<?= Template::escape(is_array($img) ? $img['url'] ?? '' : $img) ?>" alt="" style="width:100%;height:100%;object-fit:cover;" loading="lazy">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div style="width:160px;height:120px;flex-shrink:0;border:1px solid var(--qc-border);background:var(--qc-muted);display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="image" style="width:24px;height:24px;color:var(--qc-muted-foreground);"></i>
                </div>
                <?php endif; ?>

                <div style="flex:1;min-width:0;">
                    <h3 class="qc-row-title qc-serif" style="font-size:18px;font-weight:600;margin-bottom:6px;"><?= Template::escape($album['title']) ?></h3>
                    <?php if (!empty($album['description'])): ?>
                    <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);margin-bottom:10px;line-height:1.6;"><?= Template::escape($album['description']) ?></p>
                    <?php endif; ?>
                    <div class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);display:flex;align-items:center;gap:16px;">
                        <span style="display:inline-flex;align-items:center;gap:4px;">
                            <i data-lucide="image" style="width:12px;height:12px;"></i> <?= count($album['images'] ?? []) ?> 张
                        </span>
                        <?php if (!empty($album['created_at'])): ?>
                        <span style="display:inline-flex;align-items:center;gap:4px;">
                            <i data-lucide="calendar" style="width:12px;height:12px;"></i> <?= Template::escape($album['created_at']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="qc-row-arrow" style="flex-shrink:0;color:var(--qc-muted-foreground);font-size:18px;">→</div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:80px 20px;" data-aos="fade-up">
        <p class="qc-serif" style="font-size:22px;color:var(--qc-foreground);margin-bottom:8px;">还没有相册</p>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">站长还没有上传照片,过段时间再来看看吧</p>
    </div>
    <?php endif; ?>
</div>
