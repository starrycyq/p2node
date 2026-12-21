<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <!-- 页面头 -->
    <div data-aos="fade-up">
        <div class="qc-num">TOOLS</div>
        <h1 class="qc-h2">工具</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">实用工具集合</p>
    </div>

    <?php if (!empty($tools)): ?>
    <div class="qc-divide mt-12" data-aos="fade-up">
        <?php foreach ($tools as $i => $tool): ?>
        <a href="<?= Template::escape($tool['url']) ?>"
           class="qc-row-hover block py-5">
            <div class="flex items-center gap-6">
                <span class="qc-mono flex-shrink-0" style="color:var(--qc-primary);font-size:14px;letter-spacing:0.1em;">
                    N° <?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?>
                </span>
                <div class="min-w-0 flex-1">
                    <h3 class="qc-row-title qc-serif" style="font-size:18px;font-weight:600;color:var(--qc-foreground);">
                        <?= Template::escape($tool['name']) ?>
                    </h3>
                    <?php if (!empty($tool['desc'])): ?>
                    <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);line-height:1.7;margin-top:4px;">
                        <?= Template::escape($tool['desc']) ?>
                    </p>
                    <?php endif; ?>
                </div>
                <span class="qc-underline qc-sans flex-shrink-0" style="font-size:13px;color:var(--qc-primary);">进入使用 →</span>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-20" data-aos="fade-up">
        <h3 class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:8px;">还没有工具</h3>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">在后台添加你的第一个工具吧</p>
    </div>
    <?php endif; ?>
</div>
