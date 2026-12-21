<h1><i data-lucide="link"></i> 链接管理</h1>

<div style="margin-bottom: 16px;">
    <a href="/admin/links/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 添加链接</a>
</div>

<?php if (!empty($items)): ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>图标</th>
                <th>标题</th>
                <th>链接</th>
                <th>分类</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td style="font-size: 1.1em;"><?= Template::escape($item['icon'] ?? '') ?></td>
                <td style="font-weight: 500;"><?= Template::escape($item['title']) ?></td>
                <td style="color: var(--primary); font-size: 0.82em; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <a href="<?= Template::escape($item['url']) ?>" target="_blank" style="display: inline-flex; align-items: center; gap: 3px;"><?= Template::escape($item['url']) ?> <i data-lucide="external-link" style="width:11px;height:11px;"></i></a>
                </td>
                <td style="color: var(--text-muted); font-size: 0.85em;"><?= Template::escape($item['category'] ?? '未分类') ?></td>
                <td>
                    <a href="/admin/links/edit/<?= $item['id'] ?>" class="btn btn-sm btn-secondary"><i data-lucide="pencil" style="width:12px;height:12px;"></i></a>
                    <form method="POST" action="/admin/links/delete" style="display:inline;" onsubmit="return confirm('确定删除？')">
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
    <i data-lucide="link"></i>
    <p>还没有链接</p>
    <a href="/admin/links/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 添加第一个链接</a>
</div>
<?php endif; ?>
