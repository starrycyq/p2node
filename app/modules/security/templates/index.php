<h1><i data-lucide="shield"></i> 安全巡检</h1>

<p style="color: var(--text-muted); font-size: 0.85em;">巡检时间：<?= Template::escape($checked_at) ?></p>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px;">
    <div class="card" style="text-align: center; padding: 12px; border-top: 3px solid #ef4444;">
        <div style="font-size: 1.5rem; font-weight: 700; color: #ef4444;"><?= $summary['danger'] ?></div>
        <div style="font-size: 0.82rem; color: var(--text-muted);">需要处理</div>
    </div>
    <div class="card" style="text-align: center; padding: 12px; border-top: 3px solid #f59e0b;">
        <div style="font-size: 1.5rem; font-weight: 700; color: #f59e0b;"><?= $summary['warn'] ?></div>
        <div style="font-size: 0.82rem; color: var(--text-muted);">建议关注</div>
    </div>
    <div class="card" style="text-align: center; padding: 12px; border-top: 3px solid #10b981;">
        <div style="font-size: 1.5rem; font-weight: 700; color: #10b981;"><?= $summary['ok'] ?></div>
        <div style="font-size: 0.82rem; color: var(--text-muted);">一切正常</div>
    </div>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>状态</th>
                <th>检查项</th>
                <th>详情</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($checks as $key => $c): ?>
            <tr>
                <td>
                    <?php if ($c['status'] === 'ok'): ?>
                    <span class="status-badge" style="background: rgba(16,185,129,0.1); color: #10b981;">正常</span>
                    <?php elseif ($c['status'] === 'warn'): ?>
                    <span class="status-badge" style="background: rgba(245,158,11,0.1); color: #f59e0b;">建议</span>
                    <?php else: ?>
                    <span class="status-badge" style="background: rgba(239,68,68,0.1); color: #ef4444;">风险</span>
                    <?php endif; ?>
                </td>
                <td style="font-weight: 500; white-space: nowrap;"><?= Template::escape($c['title']) ?></td>
                <td style="color: var(--text-secondary); font-size: 0.85em;"><?= Template::escape($c['detail']) ?></td>
                <td style="white-space: nowrap;">
                    <?php if (!empty($c['action'])): ?>
                    <form method="POST" action="/admin/security/actions" style="display:inline;" onsubmit="return confirm('确认执行？');">
                        <?= Template::csrfField() ?>
                        <input type="hidden" name="action" value="<?= Template::escape($c['action']) ?>">
                        <button type="submit" class="btn btn-sm btn-secondary"><?= Template::escape($c['action'] === 'firewall' ? '查看说明' : '一键处理') ?></button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card" style="margin-top: 14px; color: var(--text-muted); font-size: 0.82em;">
    <i data-lucide="info" style="width: 14px; height: 14px; vertical-align: -2px;"></i>
    巡检仅在本机执行只读检查（端口 / 防火墙 / DNS / 外联 / 文件），结果不会发送到任何外部服务器。定时巡检可加入系统计划任务运行
    <code>scripts\check_ipv6_changed.ps1</code> 或定期手动访问本页。
</div>

<!-- OS 级巡检:配合巡检脚本,把系统级检查结果回传到本页 -->
<div class="card" style="margin-top: 14px;">
    <h3 style="font-size: 15px; margin-bottom: 10px;">
        <i data-lucide="terminal" style="width: 16px; height: 16px; vertical-align: -3px;"></i>
        OS 级巡检
    </h3>
    <p style="color: var(--text-muted); font-size: 0.85em; margin-bottom: 12px;">
        Web 巡检覆盖站点层;系统层(进程 / 启动项 / 计划任务 / 账户 / 防火墙规则)
        由巡检脚本检查,结果回传本页存档。
    </p>
    <?php
    $auditFile = ROOT_DIR . '/data/audit_last.json';
    $audit = is_file($auditFile) ? (json_decode(file_get_contents($auditFile), true) ?: null) : null;
    if ($audit):
    ?>
    <div style="padding: 12px; border: 1px solid var(--qc-border, #e2e8f0); border-radius: 8px; margin-bottom: 12px;">
        <span style="color: #10b981; font-weight: 500;">上次巡检:<?= Template::escape($audit['ran_at'] ?? '未知') ?></span>
        · 发现 <strong><?= (int)($audit['findings'] ?? 0) ?></strong> 项
        <?= ((int)($audit['findings'] ?? 0) === 0) ? '· 系统干净' : '· 请查看报告' ?>
    </div>
    <?php endif; ?>
    <div style="font-size: 0.85em; color: var(--text-secondary);">
        <?php if (SecurityCheck::isWindows()): ?>
        Windows:在管理员 PowerShell 运行
        <code>scripts\inspect.ps1</code>(巡检完成后结果自动回传本页)
        <?php else: ?>
        Linux:
        <code>sudo bash scripts/inspect.sh</code>(完成后结果自动回传本页)
        <?php endif; ?>
    </div>
</div>