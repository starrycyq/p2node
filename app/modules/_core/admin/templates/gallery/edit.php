<h1><i data-lucide="<?= $album ? 'pencil' : 'plus' ?>"></i> <?= $album ? '编辑相册' : '创建相册' ?></h1>

<div class="card">
    <form method="POST" action="<?= $album ? '/admin/gallery/edit/' . $album['id'] : '/admin/gallery/create' ?>">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <label>相册标题</label>
            <input type="text" name="title" value="<?= Template::escape($album['title'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>描述</label>
            <textarea name="description" style="min-height: 70px;"><?= Template::escape($album['description'] ?? '') ?></textarea>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
            <a href="/admin/gallery" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>

<?php if ($album): ?>
    <div class="card" style="margin-top: 14px;">
        <h3 style="font-size: 0.92em; font-weight: 600; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;"><i data-lucide="camera" style="width:16px;height:16px;color:var(--primary);"></i> 照片管理</h3>

        <form method="POST" action="/admin/gallery/<?= $album['id'] ?>/upload" enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: flex-end; margin-bottom: 16px;">
            <?= Template::csrfField() ?>
            <div class="form-group" style="flex: 1; margin-bottom: 0;">
                <label>上传照片</label>
                <input type="file" name="image" accept="image/*" required>
            </div>
            <button type="submit" class="btn"><i data-lucide="upload" style="width:14px;height:14px;"></i> 上传</button>
        </form>

        <?php if (!empty($album['images'])): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 6px;">
                <?php foreach ($album['images'] as $idx => $img): ?>
                    <div style="position: relative; aspect-ratio: 1; border-radius: var(--radius-sm); overflow: hidden; background: var(--bg);">
                        <img src="<?= Template::escape($img) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <form method="POST" action="/admin/gallery/<?= $album['id'] ?>/remove-image" style="position: absolute; top: 3px; right: 3px;" onsubmit="return confirm('确定删除？')">
                            <?= Template::csrfField() ?>
                            <input type="hidden" name="index" value="<?= $idx ?>">
                            <button type="submit" style="background: rgba(0,0,0,0.5); color: #fff; border: none; border-radius: 50%; width: 22px; height: 22px; cursor: pointer; display: flex; align-items: center; justify-content: center;"><i data-lucide="x" style="width:12px;height:12px;"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty" style="padding: 20px;">
                <i data-lucide="image"></i>
                <p>还没有照片，上传第一张吧</p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>
