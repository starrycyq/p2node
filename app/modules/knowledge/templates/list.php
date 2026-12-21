<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <!-- Page Header -->
    <div data-aos="fade-up">
        <div class="qc-num">KNOWLEDGE</div>
        <h1 class="qc-h2">知识库</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);line-height:1.7;">
            AI人机协作知识体系 · 五个阶段的深度思考
        </p>
    </div>

    <!-- Stage List -->
    <div class="qc-divide" style="margin-top:48px;">
        <?php foreach ($stages as $stage): ?>
        <a class="qc-row-hover block py-8"
           href="/knowledge/stage/<?= $stage['id'] ?>"
           data-aos="fade-up">
            <div class="flex items-start gap-6">
                <div class="qc-mono"
                     style="font-size:13px;color:var(--qc-primary);min-width:80px;letter-spacing:0.1em;line-height:1.8;">
                    N° 0<?= $stage['id'] ?>
                </div>
                <div class="flex-1">
                    <h2 class="qc-row-title qc-serif"
                        style="font-size:24px;font-weight:600;line-height:1.3;">
                        <?= Template::escape($stage['name']) ?>
                    </h2>
                    <p class="qc-sans"
                       style="font-size:14px;color:var(--qc-muted-foreground);margin-top:8px;line-height:1.7;">
                        <?= Template::escape($stage['desc']) ?>
                    </p>
                    <?php if (!empty($stageCounts[$stage['id']])): ?>
                    <div class="qc-mono"
                         style="font-size:12px;color:var(--qc-secondary);margin-top:10px;letter-spacing:0.05em;">
                        <?= $stageCounts[$stage['id']] ?> 篇文章
                    </div>
                    <?php endif; ?>
                </div>
                <div class="qc-row-arrow qc-serif"
                     style="font-size:20px;color:var(--qc-primary);line-height:1.5;">
                    →
                </div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>
