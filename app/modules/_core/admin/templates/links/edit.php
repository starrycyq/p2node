<h1><i data-lucide="<?= $item ? 'pencil' : 'plus' ?>"></i> <?= $item ? '编辑链接' : '添加链接' ?></h1>

<div class="card">
    <form method="POST" action="<?= $item ? '/admin/links/edit/' . $item['id'] : '/admin/links/create' ?>">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <label>标题</label>
            <input type="text" name="title" value="<?= Template::escape($item['title'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>链接地址</label>
            <input type="url" name="url" value="<?= Template::escape($item['url'] ?? '') ?>" required placeholder="https://example.com">
        </div>
        <div class="form-group">
            <label>描述</label>
            <input type="text" name="description" value="<?= Template::escape($item['description'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>图标（emoji 或文字）</label>
            <input type="text" name="icon" value="<?= Template::escape($item['icon'] ?? '') ?>" placeholder="🔗">
        </div>
        <div class="form-group">
            <label>分类</label>
            <input type="text" name="category" value="<?= Template::escape($item['category'] ?? '') ?>" placeholder="常用工具">
        </div>
        <div class="form-group">
            <label>排序</label>
            <input type="number" name="order" value="<?= $item['order'] ?? 0 ?>">
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
            <a href="/admin/links" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>
