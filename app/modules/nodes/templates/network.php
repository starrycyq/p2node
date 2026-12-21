<div class="max-w-6xl mx-auto px-6 py-16 md:py-24">
    <!-- 页面头 -->
    <div data-aos="fade-up">
        <div class="qc-num">NETWORK</div>
        <h1 class="qc-h2">节点网络</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:16px;color:var(--qc-secondary);">
            我订阅的 P2Node 站点 · 拉取式发现 · 节点下线不影响我的数据
        </p>
    </div>

    <!-- 我的节点公告 -->
    <section class="mt-14" data-aos="fade-up">
        <div class="qc-mono" style="font-size:11px;letter-spacing:0.15em;color:var(--qc-muted-foreground);margin-bottom:12px;">我的节点 · MY NODE</div>
        <?php $p = $profile; ?>
        <?php if (!empty($p['name'])): ?>
        <div class="qc-divide" style="padding:20px 0;">
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <div class="qc-mono flex-shrink-0" style="font-size:13px;color:var(--qc-primary);">◆</div>
                <div class="flex-1 min-w-0">
                    <div class="qc-row-title qc-serif" style="font-size:18px;font-weight:600;color:var(--qc-foreground);">
                        <?= Template::escape($p['name']) ?>
                    </div>
                    <?php if (!empty($p['description'])): ?>
                    <div class="qc-sans" style="font-size:13px;color:var(--qc-muted-foreground);margin-top:4px;">
                        <?= Template::escape($p['description']) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <a href="<?= Template::escape($p['url']) ?>" target="_blank" rel="noopener"
                   class="qc-underline qc-mono flex-shrink-0" style="font-size:13px;color:var(--qc-secondary);">
                    <?= Template::escape($p['url']) ?> ↗
                </a>
            </div>
        </div>
        <?php else: ?>
        <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">
            还没有设置节点公告 ·
            <a href="/admin/nodes/profile" class="qc-underline" style="color:var(--qc-primary);">去后台填写</a>
        </p>
        <?php endif; ?>
    </section>

    <!-- 关系热点图:我的节点居中,订阅节点环绕,服务端渲染 SVG -->
    <section class="mt-14" data-aos="fade-up">
        <div class="qc-mono" style="font-size:11px;letter-spacing:0.15em;color:var(--qc-muted-foreground);margin-bottom:12px;">关系图 · GRAPH</div>
        <?php
        $online = array_filter($nodes, fn($n) => $n['online']);
        $offline = array_filter($nodes, fn($n) => !$n['online']);
        $count = count($online) + count($offline);
        if ($count > 0):
        ?>
        <div style="position:relative;width:100%;aspect-ratio:1/1;max-width:560px;margin:0 auto;">
            <svg viewBox="0 0 400 400" style="width:100%;height:100%;" role="img" aria-label="节点关系图">
                <?php
                // 中心 = 我的节点;订阅节点环形排布
                $cx = 200; $cy = 200;
                $labelR = 130;
                $labels = [];
                foreach ($nodes as $i => $n) {
                    $angle = 2 * M_PI * ($i / max($count, 1)) - M_PI / 2;
                    $labels[] = [
                        'x' => $cx + $labelR * cos($angle),
                        'y' => $cy + $labelR * sin($angle),
                        'node' => $n,
                    ];
                }
                foreach ($labels as $l):
                    $color = $l['node']['online'] ? 'var(--qc-primary)' : 'var(--qc-border)';
                ?>
                <line x1="<?= $cx ?>" y1="<?= $cy ?>" x2="<?= round($l['x'], 1) ?>" y2="<?= round($l['y'], 1) ?>"
                      style="stroke:<?= $color ?>;stroke-width:1;<?= $l['node']['online'] ? '' : 'stroke-dasharray:4 4' ?>" />
                <?php endforeach; ?>
                <!-- 中心节点 -->
                <circle cx="<?= $cx ?>" cy="<?= $cy ?>" r="34"
                        style="fill:var(--qc-primary);" />
                <text x="<?= $cx ?>" y="<?= $cy + 4 ?>" text-anchor="middle"
                      style="font-size:10px;fill:#fff;font-family:var(--qc-sans);letter-spacing:0.1em;">ME</text>
                <?php foreach ($labels as $l): ?>
                <?php $n = $l['node']; $short = mb_substr($n['name'], 0, 8); ?>
                <circle cx="<?= round($l['x'], 1) ?>" cy="<?= round($l['y'], 1) ?>" r="22"
                        style="fill:<?= $n['online'] ? 'var(--qc-card)' : 'var(--qc-muted-foreground,#999)' ?>;stroke:<?= $n['online'] ? 'var(--qc-primary)' : 'var(--qc-border)' ?>;stroke-width:1.5;<?= $n['online'] ? '' : 'stroke-dasharray:3 3' ?>" />
                <text x="<?= round($l['x'], 1) ?>" y="<?= round($l['y'] + 4, 1) ?>" text-anchor="middle"
                      style="font-size:9px;fill:<?= $n['online'] ? 'var(--qc-foreground)' : 'var(--qc-muted-foreground)' ?>;font-family:var(--qc-sans);"><?= Template::escape($short) ?></text>
                <?php endforeach; ?>
            </svg>
        </div>
        <div class="qc-mono flex items-center justify-center gap-6 mt-3" style="font-size:11px;color:var(--qc-muted-foreground);">
            <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--qc-primary);margin-right:6px;"></span>在线 <?= count($online) ?></span>
            <span><span style="display:inline-block;width:8px;height:8px;border-radius:50%;border:1px dashed var(--qc-border);margin-right:6px;"></span>已下线 <?= count($offline) ?></span>
        </div>
        <?php else: ?>
        <p class="qc-sans text-center" style="font-size:14px;color:var(--qc-muted-foreground);">还没有订阅任何节点 · 在后台「节点网络」里添加吧</p>
        <?php endif; ?>
    </section>

    <!-- 订阅清单 -->
    <section class="mt-14" data-aos="fade-up">
        <div class="qc-mono" style="font-size:11px;letter-spacing:0.15em;color:var(--qc-muted-foreground);margin-bottom:12px;">订阅清单 · FOLLOWS (<?= count($follows) ?>)</div>
        <?php if (!empty($follows)): ?>
        <div class="qc-divide">
            <?php foreach ($follows as $i => $f): ?>
            <?php
            $status = null;
            foreach ($nodes as $n) {
                if (($n['url'] ?? '') === rtrim($f['url'] ?? '', '/')) { $status = $n['online']; break; }
            }
            $online = $status === true;
            $offline = $status === false;
            $followerCount = 0;
            foreach ($nodes as $n) {
                if (($n['url'] ?? '') === rtrim($f['url'] ?? '', '/')) {
                    $followerCount = count($n['followers'] ?? []);
                    break;
                }
            }
            ?>
            <div class="qc-row-hover block py-4">
                <div class="flex items-center gap-4">
                    <span class="qc-mono flex-shrink-0" style="font-size:11px;color:<?= $online ? 'var(--qc-primary)' : 'var(--qc-muted-foreground)' ?>;letter-spacing:0.1em;">
                        <?= $online ? '●' : '○' ?>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="qc-row-title qc-serif" style="font-size:15px;font-weight:600;color:var(--qc-foreground);">
                            <?= Template::escape($f['name']) ?>
                        </div>
                        <?php if (!empty($f['description'])): ?>
                        <div class="qc-sans" style="font-size:13px;color:var(--qc-muted-foreground);margin-top:2px;">
                            <?= Template::escape($f['description']) ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="flex items-center gap-4 flex-shrink-0">
                        <?php if ($online): ?>
                        <span class="qc-mono" style="font-size:11px;color:var(--qc-muted-foreground);">被 <?= $followerCount ?> 人订阅</span>
                        <a href="<?= Template::escape($f['url']) ?>" target="_blank" rel="noopener"
                           class="qc-row-arrow qc-mono" style="color:var(--qc-primary);">→</a>
                        <?php else: ?>
                        <span class="qc-mono" style="font-size:11px;color:var(--qc-muted-foreground);">已下线</span>
                        <a href="<?= Template::escape($f['url']) ?>" target="_blank" rel="noopener"
                           class="qc-row-arrow qc-mono" style="color:var(--qc-muted-foreground);">→</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-12" data-aos="fade-up">
            <h3 class="qc-serif" style="font-size:20px;color:var(--qc-foreground);margin-bottom:8px;">还没有订阅任何节点</h3>
            <p class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);">
                在后台添加你关注的 P2Node 站点,或手动分享你的节点清单
            </p>
        </div>
        <?php endif; ?>
    </section>
</div>
