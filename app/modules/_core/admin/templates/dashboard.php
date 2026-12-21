<!-- Welcome Banner -->
<div class="welcome-banner">
    <h2>欢迎回来，管理员</h2>
    <p>这里是你站点的控制中心，可以管理内容、调整设置、查看系统状态。</p>
    <span class="welcome-time">🕐 <?= date('Y-m-d H:i:s') ?></span>
</div>

<!-- Stats -->
<div class="stats">
    <a href="/admin/blog" class="stat" style="text-decoration: none; color: inherit;">
        <div class="num"><?= $stats['posts'] ?? 0 ?></div>
        <div class="label"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg> 文章</div>
    </a>
    <a href="/admin/portfolio" class="stat" style="text-decoration: none; color: inherit;">
        <div class="num"><?= $stats['portfolio'] ?? 0 ?></div>
        <div class="label"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg> 作品</div>
    </a>
    <a href="/admin/links" class="stat" style="text-decoration: none; color: inherit;">
        <div class="num"><?= $stats['links'] ?? 0 ?></div>
        <div class="label"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg> 链接</div>
    </a>
    <a href="/admin/timeline" class="stat" style="text-decoration: none; color: inherit;">
        <div class="num"><?= $stats['timeline'] ?? 0 ?></div>
        <div class="label"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> 动态</div>
    </a>
    <a href="/admin/files" class="stat" style="text-decoration: none; color: inherit;">
        <div class="num"><?= $stats['files'] ?? 0 ?></div>
        <div class="label"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg> 文件</div>
    </a>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <a href="/admin/blog/create" class="quick-action">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        写文章
    </a>
    <a href="/admin/portfolio/create" class="quick-action">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
        添加作品
    </a>
    <a href="/admin/links/create" class="quick-action">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        添加链接
    </a>
    <a href="/admin/files" class="quick-action">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
        上传文件
    </a>
    <a href="/admin/settings" class="quick-action">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        站点设置
    </a>
    <a href="/admin/modules" class="quick-action">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.91 8.84 14.8 2.72a2.8 2.8 0 0 0-3.79 0L3.1 10.62a2.8 2.8 0 0 0 0 3.79l6.12 6.12a2.8 2.8 0 0 0 3.79 0l7.9-7.9a2.8 2.8 0 0 0 0-3.79z"/></svg>
        模块管理
    </a>
</div>

<!-- Two Column -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
    <!-- Enabled Modules -->
    <div class="card" style="margin-bottom: 0;">
        <h3 style="font-size: 0.9em; font-weight: 600; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent);"><path d="M20.91 8.84 14.8 2.72a2.8 2.8 0 0 0-3.79 0L3.1 10.62a2.8 2.8 0 0 0 0 3.79l6.12 6.12a2.8 2.8 0 0 0 3.79 0l7.9-7.9a2.8 2.8 0 0 0 0-3.79z"/></svg>
            已启用模块
            <span style="font-weight: 400; font-size: 0.8em; color: var(--text-muted);"><?= count($modules ?? []) ?></span>
        </h3>
        <div style="display: flex; flex-wrap: wrap; gap: 6px;">
            <?php foreach ($modules as $name => $meta): ?>
            <span class="tag" style="font-size: 0.8em; padding: 5px 12px;">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 4px; opacity: 0.7;"><?= Template::escape($meta['lucide'] ?? 'circle') ?></svg>
                <?= Template::escape($meta['title'] ?? $name) ?>
            </span>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- System Info -->
    <div class="card" style="margin-bottom: 0;">
        <h3 style="font-size: 0.9em; font-weight: 600; margin-bottom: 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--text-muted);"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
            系统信息
        </h3>
        <table style="margin: 0;">
            <tr>
                <td style="width: 100px; color: var(--text-muted); font-size: 0.82em; border-bottom: 1px solid var(--border-light);">框架版本</td>
                <td style="font-size: 0.84em; border-bottom: 1px solid var(--border-light);"><span class="status-badge active">P2Node 2.0</span></td>
            </tr>
            <tr>
                <td style="color: var(--text-muted); font-size: 0.82em; border-bottom: 1px solid var(--border-light);">PHP 版本</td>
                <td style="font-size: 0.84em; border-bottom: 1px solid var(--border-light);"><?= phpversion() ?></td>
            </tr>
            <tr>
                <td style="color: var(--text-muted); font-size: 0.82em; border-bottom: 1px solid var(--border-light);">服务器时间</td>
                <td style="font-size: 0.84em; border-bottom: 1px solid var(--border-light);"><?= date('Y-m-d H:i:s') ?></td>
            </tr>
            <tr>
                <td style="color: var(--text-muted); font-size: 0.82em; border-bottom: none;">数据目录</td>
                <td style="font-size: 0.82em; border-bottom: none; font-family: monospace; color: var(--text-secondary);"><?= Template::escape(DATA_DIR) ?></td>
            </tr>
        </table>
    </div>
</div>