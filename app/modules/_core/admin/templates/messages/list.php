<h1><i data-lucide="message-circle"></i> 留言管理</h1>

<?php if ($success = Session::getFlash('success')): ?>
<div class="alert alert-success"><?= Template::escape($success) ?></div>
<?php endif; ?>
<?php if ($error = Session::getFlash('error')): ?>
<div class="alert alert-error"><?= Template::escape($error) ?></div>
<?php endif; ?>

<?php
$pending = 0;
$replied = 0;
$archived = 0;
foreach ($messages as $m) {
    if ($m['status'] === 'pending') $pending++;
    elseif ($m['status'] === 'replied') $replied++;
    else $archived++;
}
?>

<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 20px;">
    <div class="card" style="text-align: center; padding: 12px;">
        <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary);"><?= $pending ?></div>
        <div style="font-size: 0.82rem; color: var(--text-muted);">待处理</div>
    </div>
    <div class="card" style="text-align: center; padding: 12px;">
        <div style="font-size: 1.5rem; font-weight: 700; color: var(--success);"><?= $replied ?></div>
        <div style="font-size: 0.82rem; color: var(--text-muted);">已回复</div>
    </div>
    <div class="card" style="text-align: center; padding: 12px;">
        <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-muted);"><?= $archived ?></div>
        <div style="font-size: 0.82rem; color: var(--text-muted);">已归档</div>
    </div>
</div>

<?php if (!empty($messages)): ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>状态</th>
                <th>昵称</th>
                <th>内容</th>
                <th>时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $msg): ?>
            <tr>
                <td>
                    <?php if ($msg['status'] === 'pending'): ?>
                    <span class="status-badge" style="background: rgba(245,158,11,0.1); color: #f59e0b;">待处理</span>
                    <?php elseif ($msg['status'] === 'replied'): ?>
                    <span class="status-badge" style="background: rgba(16,185,129,0.1); color: #10b981;">已回复</span>
                    <?php else: ?>
                    <span class="status-badge" style="background: rgba(107,114,128,0.1); color: #6b7280;">已归档</span>
                    <?php endif; ?>
                </td>
                <td style="font-weight: 500;"><?= Template::escape($msg['name']) ?></td>
                <td style="color: var(--text-secondary); font-size: 0.85em; max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <?= Template::escape(mb_substr($msg['content'], 0, 60)) ?>
                    <?php if ($msg['reply']): ?>
                    <span style="color: var(--primary); font-size: 0.78em;"> [已回复]</span>
                    <?php endif; ?>
                </td>
                <td style="color: var(--text-muted); font-size: 0.82em;"><?= Template::escape($msg['created_at']) ?></td>
                <td>
                    <a href="/admin/messages/view/<?= $msg['id'] ?>" class="btn btn-sm btn-secondary">
                        <i data-lucide="eye" style="width:12px;height:12px;"></i>
                    </a>
                    <form method="POST" action="/admin/messages/delete/<?= $msg['id'] ?>" style="display:inline;" onsubmit="return confirm('确定删除？')">
                        <?= Template::csrfField() ?>
                        <button type="submit" class="btn btn-sm btn-danger"><i data-lucide="trash-2" style="width:12px;height:12px;"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
<div class="card empty">
    <i data-lucide="message-circle"></i>
    <p>暂无留言</p>
</div>
<?php endif; ?>
