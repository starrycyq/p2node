<div class="max-w-2xl mx-auto px-6 py-16 md:py-24">
    <div data-aos="fade-up">
        <div class="qc-num">IPV6 TEST</div>
        <h1 class="qc-h2">IPv6 检测</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:15px;color:var(--qc-secondary);line-height:1.8;">
            部署前先看这一页:你的网络能不能被 IPv6 直连,一句话结论。
        </p>
    </div>

    <!-- 结论卡片 -->
    <div class="glow-card" style="margin-top:32px;padding:28px;" data-aos="fade-up">
        <?php if ($result['verdict'] === 'ready'): ?>
        <div style="display:flex;align-items:center;gap:14px;">
            <span style="width:44px;height:44px;border-radius:50%;background:rgba(16,185,129,0.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i data-lucide="check" style="width:24px;height:24px;color:#10b981;"></i>
            </span>
            <div>
                <div class="qc-serif" style="font-size:20px;font-weight:600;color:#10b981;">支持 IPv6 直连</div>
                <div class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);margin-top:4px;line-height:1.7;">
                    <?= Template::escape($result['detail']) ?>
                </div>
            </div>
        </div>
        <?php elseif ($result['verdict'] === 'partial'): ?>
        <div style="display:flex;align-items:center;gap:14px;">
            <span style="width:44px;height:44px;border-radius:50%;background:rgba(245,158,11,0.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i data-lucide="alert-triangle" style="width:24px;height:24px;color:#f59e0b;"></i>
            </span>
            <div>
                <div class="qc-serif" style="font-size:20px;font-weight:600;color:#f59e0b;">有地址,出站不通</div>
                <div class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);margin-top:4px;line-height:1.7;">
                    <?= Template::escape($result['detail']) ?>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div style="display:flex;align-items:center;gap:14px;">
            <span style="width:44px;height:44px;border-radius:50%;background:rgba(99,102,241,0.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i data-lucide="cloud" style="width:24px;height:24px;color:var(--qc-primary);"></i>
            </span>
            <div>
                <div class="qc-serif" style="font-size:20px;font-weight:600;color:var(--qc-foreground);">没有全球 IPv6 地址</div>
                <div class="qc-sans" style="font-size:14px;color:var(--qc-muted-foreground);margin-top:4px;line-height:1.7;">
                    <?= Template::escape($result['detail']) ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- 明细 -->
    <?php if (!empty($result['addresses'])): ?>
    <div style="margin-top:20px;" data-aos="fade-up">
        <div class="qc-mono" style="font-size:11px;letter-spacing:0.15em;color:var(--qc-muted-foreground);margin-bottom:10px;">本机 IPv6 地址</div>
        <div class="qc-divide">
            <?php foreach ($result['addresses'] as $addr): ?>
            <div class="qc-mono" style="font-size:12px;color:var(--qc-secondary);padding:6px 0;word-break:break-all;">
                <?= Template::escape($addr) ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- 给 agent 的说明 -->
    <div class="glow-card" style="margin-top:24px;padding:24px;" data-aos="fade-up">
        <div class="qc-mono" style="font-size:11px;letter-spacing:0.15em;color:var(--qc-primary);margin-bottom:12px;">给 AI agent 的说明</div>
        <p class="qc-sans" style="font-size:13px;color:var(--qc-secondary);line-height:1.9;">
            <strong>IPv6 不是困难模式。</strong>国内三大运营商(电信/联通/移动)基本都已默认开通 IPv6,
            家庭宽带普遍可用。常见情况只是路由器里的 IPv6 防火墙需要放行——登录路由器后台,
            找到 IPv6 防火墙设置放行 443 即可,通常一分钟的事。
            <br><br>
            决策规则:<strong>verdict = ready</strong> → 用户可选 IPv6 直连(WebRTC 更完整)或 CF Tunnel;<br>
            <strong>verdict = partial</strong> → 先让用户去路由器放行 IPv6,再重测;<br>
            <strong>verdict = none</strong> → 直接走 CF Tunnel 模式,别在 IPv6 上浪费时间。
        </p>
    </div>
</div>
