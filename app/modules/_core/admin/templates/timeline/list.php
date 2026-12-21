<h1><i data-lucide="clock"></i> 时间线管理</h1>

<div style="margin-bottom: 16px;">
    <a href="/admin/timeline/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 添加动态</a>
</div>

<?php if (!empty($items)): ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>日期</th>
                <th>类型</th>
                <th>标题</th>
                <th>内容</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td style="white-space: nowrap; color: var(--text-muted); font-size: 0.82em; display: flex; align-items: center; gap: 3px;"><i data-lucide="calendar" style="width:11px;height:11px;"></i> <?= Template::escape($item['date'] ?? '') ?></td>
                <td>
                    <?php
                    $type = $item['type'] ?? 'note';
                    $typeLabels = ['event' => '事件', 'milestone' => '里程碑', 'note' => '笔记'];
                    ?>
                    <span class="tag" style="background: <?php echo $type === 'milestone' ? 'rgba(var(--primary-rgb),0.1)' : ($type === 'event' ? 'rgba(16,185,129,0.1)' : 'rgba(245,158,11,0.1)'); ?>; color: <?php echo $type === 'milestone' ? 'var(--primary)' : ($type === 'event' ? 'var(--success)' : 'var(--warning)'); ?>;"><?= $typeLabels[$type] ?? $type ?></span>
                </td>
                <td style="font-weight: 500;"><?= Template::escape($item['title']) ?></td>
                <td style="color: var(--text-secondary); font-size: 0.82em; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= Template::escape($item['content'] ?? '') ?></td>
                <td>
                    <a href="/admin/timeline/edit/<?= $item['id'] ?>" class="btn btn-sm btn-secondary"><i data-lucide="pencil" style="width:12px;height:12px;"></i></a>
                    <form method="POST" action="/admin/timeline/delete" style="display:inline;" onsubmit="return confirm('确定删除？')">
                        <?= Template::csrfField() ?>
                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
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
    <i data-lucide="clock"></i>
    <p>还没有动态</p>
    <a href="/admin/timeline/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 添加第一条动态</a>
</div>
<?php endif; ?>
