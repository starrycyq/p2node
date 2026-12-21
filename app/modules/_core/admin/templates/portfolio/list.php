<h1><i data-lucide="briefcase"></i> 作品集管理</h1>

<div style="margin-bottom: 16px;">
    <a href="/admin/portfolio/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 添加作品</a>
</div>

<?php if (!empty($items)): ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>排序</th>
                <th>标题</th>
                <th>描述</th>
                <th>标签</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td style="color: var(--text-muted);"><?= $item['order'] ?? 0 ?></td>
                <td style="font-weight: 500;">
                    <?php if (!empty($item['url'])): ?>
                    <a href="<?= Template::escape($item['url']) ?>" target="_blank" style="color: var(--text); display: inline-flex; align-items: center; gap: 3px;"><?= Template::escape($item['title']) ?> <i data-lucide="external-link" style="width:12px;height:12px;color:var(--text-muted);"></i></a>
                    <?php else: ?>
                    <?= Template::escape($item['title']) ?>
                    <?php endif; ?>
                </td>
                <td style="color: var(--text-secondary); font-size: 0.82em; max-width: 180px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?= Template::escape($item['description'] ?? '') ?></td>
                <td>
                    <?php if (!empty($item['tags'])): ?>
                    <?php foreach (array_slice($item['tags'], 0, 2) as $tag): ?>
                    <span class="tag"><?= Template::escape($tag) ?></span>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/admin/portfolio/edit/<?= $item['id'] ?>" class="btn btn-sm btn-secondary"><i data-lucide="pencil" style="width:12px;height:12px;"></i></a>
                    <form method="POST" action="/admin/portfolio/delete" style="display:inline;" onsubmit="return confirm('确定删除？')">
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
    <i data-lucide="briefcase"></i>
    <p>还没有作品</p>
    <a href="/admin/portfolio/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 添加第一个作品</a>
</div>
<?php endif; ?>
