<h1><i data-lucide="image"></i> 相册管理</h1>

<div style="margin-bottom: 16px;">
    <a href="/admin/gallery/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 创建相册</a>
</div>

<?php if (!empty($albums)): ?>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 12px;">
    <?php foreach ($albums as $album): ?>
    <div class="card" style="margin-bottom: 0;">
        <?php if (!empty($album['images'])): ?>
        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 3px; margin: -20px -22px 12px; height: 100px; overflow: hidden;">
            <?php foreach (array_slice($album['images'], 0, 4) as $img): ?>
            <div style="background: var(--bg); overflow: hidden;">
                <img src="<?= Template::escape($img) ?>" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <h3 style="font-size: 0.92em; font-weight: 600; margin-bottom: 3px;"><?= Template::escape($album['title']) ?></h3>
        <p style="color: var(--text-muted); font-size: 0.78em; margin-bottom: 10px; display: flex; align-items: center; gap: 3px;"><i data-lucide="image" style="width:12px;height:12px;"></i> <?= count($album['images'] ?? []) ?> 张照片</p>
        <div style="display: flex; gap: 5px;">
            <a href="/admin/gallery/edit/<?= $album['id'] ?>" class="btn btn-sm btn-secondary"><i data-lucide="pencil" style="width:12px;height:12px;"></i> 编辑</a>
            <form method="POST" action="/admin/gallery/delete" style="display:inline;" onsubmit="return confirm('确定删除？')">
                <?= Template::csrfField() ?>
                <input type="hidden" name="id" value="<?= $album['id'] ?>">
                <button type="submit" class="btn btn-sm btn-danger"><i data-lucide="trash-2" style="width:12px;height:12px;"></i></button>
            </form>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="card empty">
    <i data-lucide="image"></i>
    <p>还没有相册</p>
    <a href="/admin/gallery/create" class="btn"><i data-lucide="plus" style="width:14px;height:14px;"></i> 创建第一个相册</a>
</div>
<?php endif; ?>
