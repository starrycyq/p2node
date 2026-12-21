<h1><i data-lucide="plus"></i> 添加节点</h1>

<div class="card">
    <form method="POST" action="/admin/nodes/create">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <label>节点名称</label>
            <input type="text" name="name" value="<?= Template::escape($item['name'] ?? '') ?>" required placeholder="朋友的站点">
        </div>
        <div class="form-group">
            <label>节点地址</label>
            <input type="url" name="url" value="<?= Template::escape($item['url'] ?? '') ?>" required placeholder="https://example.com">
        </div>
        <div class="form-group">
            <label>一句话介绍</label>
            <input type="text" name="description" value="<?= Template::escape($item['description'] ?? '') ?>" placeholder="这个站是关于什么的">
        </div>
        <div class="form-group">
            <label>主题(可选)</label>
            <input type="text" name="theme" value="<?= Template::escape($item['theme'] ?? '') ?>" placeholder="default / magazine / qingcheng">
        </div>
        <div class="form-group">
            <label>排序</label>
            <input type="number" name="order" value="<?= $item['order'] ?? 0 ?>">
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
            <a href="/admin/nodes" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>
