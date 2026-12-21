<h1><i data-lucide="network"></i> 节点订阅</h1>

<div style="margin-bottom: 16px;">
    <a href="/admin/nodes/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 添加节点</a>
    <a href="/network" class="btn btn-secondary" target="_blank">查看网络页 ↗</a>
</div>

<?php if (!empty($items)): ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>名称</th>
                <th>地址</th>
                <th>介绍</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td style="font-weight: 500;"><?= Template::escape($item['name']) ?></td>
                <td style="color: var(--primary); font-size: 0.82em; max-width: 220px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <a href="<?= Template::escape($item['url']) ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 3px;"><?= Template::escape($item['url']) ?> <i data-lucide="external-link" style="width:11px;height:11px;"></i></a>
                </td>
                <td style="color: var(--text-muted); font-size: 0.85em;"><?= Template::escape($item['description'] ?? '') ?></td>
                <td>
                    <form method="POST" action="/admin/nodes/delete" style="display:inline;" onsubmit="return confirm('确定取消订阅？')">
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
    <i data-lucide="network"></i>
    <p>还没有订阅任何节点</p>
    <a href="/admin/nodes/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 添加第一个节点</a>
</div>
<?php endif; ?>
