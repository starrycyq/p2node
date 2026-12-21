<div class="max-w-6xl mx-auto px-6 py-16 md:py-24">
    <div class="flex flex-col lg:flex-row gap-12">
        <!-- Sidebar -->
        <aside class="lg:w-60 flex-shrink-0" data-aos="fade-right">
            <div class="sticky top-24">
                <!-- 页面标题区 -->
                <div class="qc-num">BLOG</div>
                <h1 class="qc-h2">博客</h1>
                <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>

                <!-- 系列筛选标题 -->
                <div class="qc-mono" style="font-size:11px;letter-spacing:0.15em;color:var(--qc-muted-foreground);margin-bottom:12px;">系列 · SERIES</div>

                <!-- 系列列表 -->
                <nav class="qc-divide">
                    <a href="/blog"
                       class="flex items-center justify-between py-2.5 transition-colors"
                       style="color:<?= empty($currentSeries) ? 'var(--qc-primary)' : 'var(--qc-secondary)' ?>;"
                       onmouseover="this.style.color='var(--qc-primary)'"
                       onmouseout="this.style.color='<?= empty($currentSeries) ? 'var(--qc-primary)' : 'var(--qc-secondary)' ?>'">
                        <span class="qc-sans" style="font-size:14px;"><?= empty($currentSeries) ? '▸ ' : '' ?>全部文章</span>
                        <span class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);"><?= $total ?></span>
                    </a>
                    <?php foreach ($series as $s): ?>
                    <a href="/blog?series=<?= Template::escape($s['id']) ?>"
                       class="flex items-center justify-between py-2.5 transition-colors"
                       style="color:<?= $currentSeries === $s['id'] ? 'var(--qc-primary)' : 'var(--qc-secondary)' ?>;"
                       onmouseover="this.style.color='var(--qc-primary)'"
                       onmouseout="this.style.color='<?= $currentSeries === $s['id'] ? 'var(--qc-primary)' : 'var(--qc-secondary)' ?>'">
                        <span class="qc-sans" style="font-size:14px;"><?= $currentSeries === $s['id'] ? '▸ ' : '' ?><?= Template::escape($s['name']) ?></span>
                        <span class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);"><?= $seriesCounts[$s['id']] ?? 0 ?></span>
                    </a>
                    <?php endforeach; ?>
                </nav>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 min-w-0">
            <!-- 栏目头 -->
            <div class="flex items-center justify-between mb-2" data-aos="fade-up">
                <h2 class="qc-serif" style="font-size:20px;font-weight:600;color:var(--qc-foreground);">
                    <?php
                    $currentSeriesName = '全部文章';
                    if ($currentSeries) {
                        foreach ($series as $s) {
                            if ($s['id'] === $currentSeries) {
                                $currentSeriesName = $s['name'];
                                break;
                            }
                        }
                    }
                    echo Template::escape($currentSeriesName);
                    ?>
                </h2>
                <span class="qc-mono" style="font-size:12px;color:var(--qc-muted-foreground);">共 <?= $total ?> 篇</span>
            </div>
            <div style="height:1px;background:var(--qc-border);margin-bottom:40px;" data-aos="fade-up"></div>

            <?php if (!empty($posts)): ?>
            <div class="qc-divide">
                <?php foreach ($posts as $i => $post): ?>
                <?php
                $postDate = explode(' ', $post['created_at'])[0];
                $postDate = substr($postDate, 0, 10);
                ?>
                <a href="/blog/<?= $post['id'] ?>" class="qc-row-hover block py-6" data-aos="fade-up" data-aos-delay="<?= $i * 50 ?>">
                    <div class="flex items-start gap-6">
                        <div class="qc-mono" style="font-size:13px;color:var(--qc-muted-foreground);min-width:110px;flex-shrink:0;padding-top:4px;">
                            <?= Template::escape($postDate) ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <h2 class="qc-row-title qc-serif" style="font-size:20px;font-weight:600;line-height:1.4;color:var(--qc-foreground);">
                                <?= Template::escape($post['title']) ?>
                            </h2>
                            <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);margin-top:6px;line-clamp:1;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden;">
                                <?= Template::escape(Template::excerpt($post['content'], 100)) ?>
                            </p>
                            <div class="flex items-center gap-3 flex-wrap" style="margin-top:10px;">
                                <?php if (!empty($post['series'])): ?>
                                <?php
                                $seriesInfo = null;
                                foreach ($series as $s) {
                                    if ($s['id'] === $post['series']) {
                                        $seriesInfo = $s;
                                        break;
                                    }
                                }
                                ?>
                                <?php if ($seriesInfo): ?>
                                <span class="qc-tag-seal"><?= Template::escape($seriesInfo['name']) ?></span>
                                <?php endif; ?>
                                <?php endif; ?>
                                <?php if (!empty($post['tags'])): ?>
                                <?php foreach (array_slice($post['tags'], 0, 3) as $tag): ?>
                                <span class="qc-mono" style="font-size:11px;color:var(--qc-muted-foreground);">#<?= Template::escape($tag) ?></span>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="qc-row-arrow qc-serif" style="font-size:18px;color:var(--qc-primary);flex-shrink:0;padding-top:4px;">→</div>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <nav class="flex items-center justify-center gap-4 mt-12" data-aos="fade-up">
                <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?><?= $currentSeries ? '&series=' . $currentSeries : '' ?>"
                   class="qc-underline qc-mono"
                   style="font-size:13px;color:var(--qc-secondary);">← 上一页</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                <span class="qc-seal" style="width:32px;height:32px;font-size:13px;display:inline-flex;align-items:center;justify-content:center;"><?= $i ?></span>
                <?php else: ?>
                <a href="?page=<?= $i ?><?= $currentSeries ? '&series=' . $currentSeries : '' ?>"
                   class="qc-underline qc-mono"
                   style="font-size:13px;color:var(--qc-secondary);display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;"><?= $i ?></a>
                <?php endif; ?>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?><?= $currentSeries ? '&series=' . $currentSeries : '' ?>"
                   class="qc-underline qc-mono"
                   style="font-size:13px;color:var(--qc-secondary);">下一页 →</a>
                <?php endif; ?>
            </nav>
            <?php endif; ?>

            <?php else: ?>
            <div class="text-center py-20" data-aos="fade-up">
                <h3 class="qc-serif" style="font-size:28px;font-weight:600;color:var(--qc-foreground);margin-bottom:12px;">还没有文章</h3>
                <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">开始写你的第一篇文章吧</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
