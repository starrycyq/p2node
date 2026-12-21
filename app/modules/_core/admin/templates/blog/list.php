<h1><i data-lucide="pen-line"></i> 文章管理</h1>

<div style="margin-bottom: 16px;">
    <a href="/admin/blog/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 写新文章</a>
</div>

<?php if (!empty($posts)): ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>标题</th>
                <th>创建时间</th>
                <th>标签</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_reverse($posts) as $post): ?>
            <tr>
                <td><a href="/blog/<?= $post['id'] ?>" target="_blank" style="color: var(--text); font-weight: 500;"><?= Template::escape($post['title']) ?></a></td>
                <td style="color: var(--text-muted); font-size: 0.82em;"><?= Template::escape($post['created_at']) ?></td>
                <td>
                    <?php if (!empty($post['tags'])): ?>
                    <?php foreach (array_slice($post['tags'], 0, 2) as $tag): ?>
                    <span class="tag"><?= Template::escape($tag) ?></span>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="/admin/blog/edit/<?= $post['id'] ?>" class="btn btn-sm btn-secondary"><i data-lucide="pencil" style="width:12px;height:12px;"></i> 编辑</a>
                    <form method="POST" action="/admin/blog/delete/<?= $post['id'] ?>" style="display:inline;" onsubmit="return confirm('确定删除？')">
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
    <i data-lucide="pen-line"></i>
    <p>还没有文章</p>
    <a href="/admin/blog/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 写第一篇文章</a>
</div>
<?php endif; ?>
