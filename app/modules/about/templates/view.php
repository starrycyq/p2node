<div class="max-w-3xl mx-auto px-6 py-16 md:py-24">
    <!-- Page Header -->
    <div data-aos="fade-up">
        <div class="qc-num">ABOUT</div>
        <h1 class="qc-h2">关于</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);line-height:1.7;">了解更多</p>
    </div>

    <!-- About Content -->
    <div style="margin-top:48px;" data-aos="fade-up">
        <article class="article-content">
            <?php if (!empty($content)): ?>
                <?php if (strpos($content, '#') !== false || strpos($content, '**') !== false || strpos($content, '- ') !== false): ?>
                    <?= Template::markdown($content) ?>
                <?php else: ?>
                    <?= nl2br(Template::escape($content)) ?>
                <?php endif; ?>
            <?php else: ?>
                <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">暂无内容</p>
            <?php endif; ?>
        </article>
    </div>

    <!-- Resume Section -->
    <?php if (!empty($resume) && !empty($resume['name'])): ?>
    <section data-aos="fade-up"
             style="border-top:1px solid var(--qc-border);border-bottom:1px solid var(--qc-border);padding:48px 0;margin-top:64px;">
        <div class="qc-num">RESUME</div>
        <h2 class="qc-h2">简历</h2>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 24px;"></div>

        <!-- Profile -->
        <div class="flex items-start gap-6" style="margin-bottom:40px;">
            <?php if (!empty($resume['avatar'])): ?>
            <img src="<?= Template::escape($resume['avatar']) ?>" alt="头像"
                 style="width:80px;height:80px;object-fit:cover;border-radius:var(--qc-radius-md,4px);border:1px solid var(--qc-border);flex-shrink:0;">
            <?php endif; ?>
            <div>
                <h3 class="qc-serif"
                    style="font-size:24px;font-weight:700;line-height:1.3;color:var(--qc-foreground);margin-bottom:4px;">
                    <?= Template::escape($resume['name']) ?>
                </h3>
                <?php if (!empty($resume['title'])): ?>
                <p class="qc-sans"
                   style="font-size:14px;color:var(--qc-primary);margin-bottom:8px;">
                    <?= Template::escape($resume['title']) ?>
                </p>
                <?php endif; ?>
                <?php if (!empty($resume['bio'])): ?>
                <p class="qc-sans"
                   style="font-size:14px;color:var(--qc-muted-foreground);line-height:1.7;">
                    <?= Template::escape($resume['bio']) ?>
                </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Skills -->
        <?php if (!empty($resume['skills'])): ?>
        <div style="margin-bottom:40px;">
            <h4 class="qc-sans"
                style="font-size:14px;font-weight:600;color:var(--qc-foreground);margin-bottom:16px;letter-spacing:0.02em;">
                技能
            </h4>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($resume['skills'] as $skill): ?>
                <span class="qc-tag-seal">
                    <?= Template::escape(is_array($skill) ? $skill['name'] ?? '' : $skill) ?>
                </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Experience -->
        <?php if (!empty($resume['experience'])): ?>
        <div style="margin-bottom:40px;">
            <h4 class="qc-sans"
                style="font-size:14px;font-weight:600;color:var(--qc-foreground);margin-bottom:20px;letter-spacing:0.02em;">
                工作经历
            </h4>
            <div class="qc-timeline">
                <?php foreach ($resume['experience'] as $exp): ?>
                <div class="qc-timeline-item">
                    <div class="qc-timeline-dot"></div>
                    <div class="flex items-start justify-between gap-4" style="margin-bottom:6px;">
                        <div>
                            <h5 class="qc-serif"
                                style="font-size:16px;font-weight:600;color:var(--qc-foreground);line-height:1.4;">
                                <?= Template::escape($exp['company'] ?? $exp['title'] ?? '') ?>
                            </h5>
                            <?php if (!empty($exp['position'])): ?>
                            <p class="qc-sans"
                               style="font-size:13px;color:var(--qc-primary);margin-top:2px;">
                                <?= Template::escape($exp['position']) ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($exp['period'])): ?>
                        <span class="qc-mono whitespace-nowrap"
                              style="font-size:12px;color:var(--qc-muted-foreground);letter-spacing:0.05em;">
                            <?= Template::escape($exp['period']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($exp['description'])): ?>
                    <p class="qc-sans"
                       style="font-size:14px;color:var(--qc-muted-foreground);line-height:1.7;margin-top:4px;">
                        <?= Template::escape($exp['description']) ?>
                    </p>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Education -->
        <?php if (!empty($resume['education'])): ?>
        <div>
            <h4 class="qc-sans"
                style="font-size:14px;font-weight:600;color:var(--qc-foreground);margin-bottom:20px;letter-spacing:0.02em;">
                教育背景
            </h4>
            <div class="qc-timeline">
                <?php foreach ($resume['education'] as $edu): ?>
                <div class="qc-timeline-item">
                    <div class="qc-timeline-dot"></div>
                    <div class="flex items-start justify-between gap-4" style="margin-bottom:6px;">
                        <div>
                            <h5 class="qc-serif"
                                style="font-size:16px;font-weight:600;color:var(--qc-foreground);line-height:1.4;">
                                <?= Template::escape($edu['school'] ?? '') ?>
                            </h5>
                            <?php if (!empty($edu['major'])): ?>
                            <p class="qc-sans"
                               style="font-size:13px;color:var(--qc-primary);margin-top:2px;">
                                <?= Template::escape($edu['major']) ?>
                            </p>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($edu['period'])): ?>
                        <span class="qc-mono whitespace-nowrap"
                              style="font-size:12px;color:var(--qc-muted-foreground);letter-spacing:0.05em;">
                            <?= Template::escape($edu['period']) ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

    <!-- Links Section -->
    <?php if (!empty($linkCategories)): ?>
    <section data-aos="fade-up" style="margin-top:64px;">
        <div class="qc-num">LINKS</div>
        <h2 class="qc-h2">常用链接</h2>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 24px;"></div>

        <?php foreach ($linkCategories as $cat => $catLinks): ?>
        <div style="margin-bottom:32px;">
            <h3 class="qc-sans"
                style="font-size:14px;font-weight:600;color:var(--qc-secondary);text-transform:uppercase;letter-spacing:0.08em;margin-bottom:0;">
                <?= Template::escape($cat) ?>
            </h3>
            <div style="height:1px;background:var(--qc-border);margin-bottom:0;"></div>
            <div class="qc-divide">
                <?php foreach ($catLinks as $idx => $link): ?>
                <a class="qc-row-hover block py-4"
                   href="<?= Template::escape($link['url']) ?>"
                   target="_blank" rel="noopener">
                    <div class="flex items-center gap-4">
                        <span class="qc-mono"
                              style="font-size:12px;color:var(--qc-primary);min-width:24px;letter-spacing:0.05em;">
                            <?= sprintf('%02d', $idx + 1) ?>
                        </span>
                        <div class="flex-1">
                            <div class="qc-row-title qc-serif"
                                 style="font-size:15px;font-weight:500;color:var(--qc-foreground);">
                                <?= Template::escape($link['title']) ?>
                            </div>
                            <?php if (!empty($link['description'])): ?>
                            <div class="qc-sans"
                                 style="font-size:13px;color:var(--qc-muted-foreground);margin-top:2px;">
                                <?= Template::escape($link['description']) ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="qc-row-arrow qc-serif"
                             style="font-size:16px;color:var(--qc-primary);">→</div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </section>
    <?php endif; ?>
</div>
