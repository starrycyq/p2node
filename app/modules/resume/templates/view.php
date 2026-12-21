<div class="max-w-5xl mx-auto px-6 py-16 md:py-24">
    <!-- 页面头 -->
    <div data-aos="fade-up">
        <div class="qc-num">RESUME</div>
        <h1 class="qc-h2">简历</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">个人履历</p>
    </div>

    <?php if (!empty($resume) && !empty($resume['name'])): ?>
    <div class="mt-12" data-aos="fade-up">
        <!-- Profile -->
        <section style="padding:32px 0;border-bottom:1px solid var(--qc-border);">
            <div class="flex items-start gap-6">
                <?php if (!empty($resume['avatar'])): ?>
                <img src="<?= Template::escape($resume['avatar']) ?>"
                     alt="头像"
                     style="width:96px;height:96px;object-fit:cover;border-radius:var(--qc-radius-md);border:1px solid var(--qc-border);flex-shrink:0;">
                <?php endif; ?>
                <div class="min-w-0 flex-1">
                    <h2 class="qc-serif" style="font-size:24px;font-weight:700;color:var(--qc-foreground);margin-bottom:6px;">
                        <?= Template::escape($resume['name']) ?>
                    </h2>
                    <?php if (!empty($resume['title'])): ?>
                    <p class="qc-sans" style="font-size:14px;color:var(--qc-primary);margin-bottom:10px;">
                        <?= Template::escape($resume['title']) ?>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($resume['bio'])): ?>
                    <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);line-height:1.7;">
                        <?= Template::escape($resume['bio']) ?>
                    </p>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Skills -->
        <?php if (!empty($resume['skills'])): ?>
        <section style="padding:32px 0;border-bottom:1px solid var(--qc-border);">
            <div class="qc-num" style="margin-bottom:16px;">技能</div>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($resume['skills'] as $skill): ?>
                <span class="qc-tag-seal"><?= Template::escape(is_array($skill) ? $skill['name'] ?? '' : $skill) ?></span>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Experience -->
        <?php if (!empty($resume['experience'])): ?>
        <section style="padding:32px 0;border-bottom:1px solid var(--qc-border);">
            <div class="qc-num" style="margin-bottom:24px;">工作经历</div>
            <div class="qc-timeline">
                <?php foreach ($resume['experience'] as $exp): ?>
                <div class="qc-timeline-item relative pl-8 pb-8 last:pb-0">
                    <span class="qc-timeline-dot"></span>
                    <h4 class="qc-serif" style="font-size:16px;font-weight:600;color:var(--qc-foreground);">
                        <?= Template::escape($exp['company'] ?? $exp['title'] ?? '') ?>
                    </h4>
                    <?php if (!empty($exp['position'])): ?>
                    <p class="qc-sans" style="font-size:13px;color:var(--qc-primary);margin-top:2px;">
                        <?= Template::escape($exp['position']) ?>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($exp['period'])): ?>
                    <p class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);margin-top:4px;">
                        <?= Template::escape($exp['period']) ?>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($exp['description'])): ?>
                    <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);line-height:1.7;margin-top:6px;">
                        <?= Template::escape($exp['description']) ?>
                    </p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Education -->
        <?php if (!empty($resume['education'])): ?>
        <section style="padding:32px 0;">
            <div class="qc-num" style="margin-bottom:24px;">教育背景</div>
            <div class="qc-timeline">
                <?php foreach ($resume['education'] as $edu): ?>
                <div class="qc-timeline-item relative pl-8 pb-8 last:pb-0">
                    <span class="qc-timeline-dot"></span>
                    <h4 class="qc-serif" style="font-size:16px;font-weight:600;color:var(--qc-foreground);">
                        <?= Template::escape($edu['school'] ?? '') ?>
                    </h4>
                    <?php if (!empty($edu['major'])): ?>
                    <p class="qc-sans" style="font-size:13px;color:var(--qc-primary);margin-top:2px;">
                        <?= Template::escape($edu['major']) ?>
                    </p>
                    <?php endif; ?>
                    <?php if (!empty($edu['period'])): ?>
                    <p class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);margin-top:4px;">
                        <?= Template::escape($edu['period']) ?>
                    </p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-20" data-aos="fade-up">
        <h3 class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:8px;">还没有简历信息</h3>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">通过后台添加你的简历数据</p>
    </div>
    <?php endif; ?>
</div>
