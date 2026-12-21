<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <div data-aos="fade-up">
        <div class="qc-num">FILES</div>
        <h1 class="qc-h2">文件</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">下载实用资源</p>
    </div>

    <?php if (!empty($files)): ?>
    <div class="qc-divide" style="margin-top:48px;">
        <?php foreach ($files as $file): ?>
        <div class="qc-row-hover" style="padding:16px 0;" data-aos="fade-up">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;">
                <div style="display:flex;align-items:center;gap:12px;min-width:0;flex:1;">
                    <i data-lucide="file" style="width:16px;height:16px;color:var(--qc-secondary);flex-shrink:0;"></i>
                    <span class="qc-row-title qc-mono" style="font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= Template::escape($file) ?></span>
                    <span class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);flex-shrink:0;">| <?= round(filesize(DATA_DIR . '/uploads/' . $file) / 1024, 1) ?> KB</span>
                </div>
                <a href="/files/download/<?= urlencode($file) ?>" class="qc-underline qc-sans" style="font-size:13px;color:var(--qc-primary);flex-shrink:0;display:inline-flex;align-items:center;gap:6px;">
                    <i data-lucide="download" style="width:13px;height:13px;"></i> 下载 →
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center;padding:80px 20px;" data-aos="fade-up">
        <p class="qc-serif" style="font-size:22px;color:var(--qc-foreground);margin-bottom:8px;">还没有文件</p>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">在后台上传第一个文件吧</p>
    </div>
    <?php endif; ?>
</div>
