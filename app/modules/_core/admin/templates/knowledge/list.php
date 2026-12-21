<h1><i data-lucide="book-open"></i> 知识库管理</h1>

<div style="margin-bottom: 16px; display: flex; gap: 10px; align-items: center;">
    <a href="/admin/knowledge/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 新建文章</a>
    <span style="color: var(--text-muted); font-size: 0.85em;">共 <?= count($articles) ?> 篇文章</span>
</div>

<?php if (!empty($articles)): ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>标题</th>
                <th>阶段</th>
                <th>分类</th>
                <th>更新时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_reverse($articles) as $article): ?>
            <tr>
                <td style="color: var(--text-muted); font-size: 0.82em;"><?= $article['id'] ?></td>
                <td style="font-weight: 500; max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                    <a href="/knowledge/article/<?= $article['stage'] ?>/<?= $article['id'] ?>" target="_blank" style="color: var(--text);"><?= Template::escape($article['title']) ?></a>
                </td>
                <td>
                    <span class="tag"><?= $stageMap[$article['stage']] ?? '未知' ?></span>
                </td>
                <td style="color: var(--text-muted); font-size: 0.82em;"><?= Template::escape($article['category'] ?? '') ?></td>
                <td style="color: var(--text-muted); font-size: 0.82em;"><?= Template::escape($article['updated_at'] ?? '') ?></td>
                <td>
                    <a href="/admin/knowledge/edit/<?= $article['id'] ?>" class="btn btn-sm btn-secondary"><i data-lucide="pencil" style="width:12px;height:12px;"></i></a>
                    <form method="POST" action="/admin/knowledge/delete" style="display:inline;" onsubmit="return confirm('确定删除？')">
                        <?= Template::csrfField() ?>
                        <input type="hidden" name="id" value="<?= $article['id'] ?>">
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
    <i data-lucide="book-open"></i>
    <p>还没有文章</p>
    <a href="/admin/knowledge/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 新建第一篇文章</a>
</div>
<?php endif; ?>
