<h1><i data-lucide="<?= $item ? 'pencil' : 'plus' ?>"></i> <?= $item ? '编辑作品' : '添加作品' ?></h1>

<div class="card">
    <form method="POST" action="<?= $item ? '/admin/portfolio/edit/' . $item['id'] : '/admin/portfolio/create' ?>">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <label>标题</label>
            <input type="text" name="title" value="<?= Template::escape($item['title'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>描述</label>
            <textarea name="description" style="min-height: 70px;"><?= Template::escape($item['description'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>图片 URL</label>
            <input type="text" name="image" value="<?= Template::escape($item['image'] ?? '') ?>" placeholder="https://example.com/image.jpg">
        </div>
        <div class="form-group">
            <label>项目链接</label>
            <input type="text" name="url" value="<?= Template::escape($item['url'] ?? '') ?>" placeholder="https://github.com/xxx">
        </div>
        <div class="form-group">
            <label>标签（逗号分隔）</label>
            <input type="text" name="tags" value="<?= Template::escape(implode(', ', $item['tags'] ?? [])) ?>">
        </div>
        <div class="form-group">
            <label>排序（数字越小越靠前）</label>
            <input type="number" name="order" value="<?= $item['order'] ?? 0 ?>">
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
            <a href="/admin/portfolio" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>
