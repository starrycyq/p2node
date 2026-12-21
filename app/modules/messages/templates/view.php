<h1><i data-lucide="message-circle"></i> 查看留言</h1>

<?php if ($success = Session::getFlash('success')): ?>
<div class="alert alert-success"><?= Template::escape($success) ?></div>
<?php endif; ?>
<?php if ($error = Session::getFlash('error')): ?>
<div class="alert alert-error"><?= Template::escape($error) ?></div>
<?php endif; ?>

<div style="margin-bottom: 16px;">
    <a href="/admin/messages" class="btn btn-sm btn-secondary">← 返回列表</a>
</div>

<!-- 留言信息 -->
<div class="card" style="margin-bottom: 16px;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
        <div>
            <span style="font-weight: 600; font-size: 1.1em;"><?= Template::escape($message['name']) ?></span>
            <?php if ($message['email']): ?>
            <span style="color: var(--text-muted); font-size: 0.85em; margin-left: 8px;"><?= Template::escape($message['email']) ?></span>
            <?php endif; ?>
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
            <?php if ($message['status'] === 'pending'): ?>
            <span class="status-badge" style="background: rgba(245,158,11,0.1); color: #f59e0b;">待处理</span>
            <?php elseif ($message['status'] === 'replied'): ?>
            <span class="status-badge" style="background: rgba(16,185,129,0.1); color: #10b981;">已回复</span>
            <?php else: ?>
            <span class="status-badge" style="background: rgba(107,114,128,0.1); color: #6b7280;">已归档</span>
            <?php endif; ?>
            <form method="POST" action="/admin/messages/archive/<?= $message['id'] ?>" style="display:inline;">
                <?= Template::csrfField() ?>
                <button type="submit" class="btn btn-sm btn-secondary">归档</button>
            </form>
            <form method="POST" action="/admin/messages/delete/<?= $message['id'] ?>" style="display:inline;" onsubmit="return confirm('确定删除？')">
                <?= Template::csrfField() ?>
                <button type="submit" class="btn btn-sm btn-danger">删除</button>
            </form>
        </div>
    </div>
    <div style="color: var(--text-muted); font-size: 0.82em; margin-bottom: 12px;">
        留言时间：<?= Template::escape($message['created_at']) ?>
    </div>
    <div style="padding: 12px; background: var(--bg); border-radius: 6px; line-height: 1.8; white-space: pre-wrap;"><?= Template::escape($message['content']) ?></div>
</div>

<!-- 回复 -->
<?php if ($message['reply']): ?>
<div class="card" style="margin-bottom: 16px; border-left: 3px solid var(--primary);">
    <div style="font-weight: 600; margin-bottom: 8px; color: var(--primary);">我的回复</div>
    <div style="color: var(--text-muted); font-size: 0.82em; margin-bottom: 8px;">
        回复时间：<?= Template::escape($message['replied_at']) ?>
    </div>
    <div style="line-height: 1.8; white-space: pre-wrap;"><?= Template::escape($message['reply']) ?></div>
</div>
<?php endif; ?>

<!-- 回复表单 -->
<?php if ($message['status'] !== 'archived'): ?>
<div class="card">
    <h3 style="font-size: 1em; font-weight: 600; margin-bottom: 12px;">
        <?= $message['reply'] ? '修改回复' : '回复留言' ?>
    </h3>
    <form method="POST" action="/admin/messages/reply/<?= $message['id'] ?>">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <textarea name="reply" rows="5" placeholder="输入回复内容..."
                      style="width: 100%; padding: 8px 12px; border: 1px solid var(--border); border-radius: 6px; font-size: 0.9em;"><?= Template::escape($message['reply'] ?? '') ?></textarea>
        </div>
        <button type="submit" class="btn">
            <i data-lucide="send" style="width:14px;height:14px;"></i>
            <?= $message['reply'] ? '更新回复' : '发送回复' ?>
        </button>
    </form>
</div>
<?php endif; ?>
