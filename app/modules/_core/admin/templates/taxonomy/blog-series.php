<div class="admin-page">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div>
            <h1 style="margin:0;font-size:1.5rem;font-weight:600;"><?= Template::escape($title) ?></h1>
            <p style="margin:4px 0 0;color:var(--text-muted);font-size:0.875rem;">
                管理博客文章的系列分类,配置存储在 <code>data/blog/series.json</code>
            </p>
        </div>
        <a href="/admin/taxonomy/knowledge-stages" class="btn btn-outline">管理知识库阶段 →</a>
    </div>

    <?php if ($flash = Session::getFlash('success')): ?>
    <div class="alert alert-success" style="padding:12px 16px;background:#f0fdf4;border:1px solid #86efac;border-radius:6px;margin-bottom:16px;">
        <?= Template::escape($flash) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="/admin/taxonomy/blog-series">
        <?= Template::csrfField() ?>
        <div id="series-list">
            <?php foreach ($items as $i => $item): ?>
            <div class="series-row" style="display:grid;grid-template-columns:120px 1fr 80px 80px 32px;gap:8px;margin-bottom:8px;align-items:center;">
                <input type="text" name="ids[]" value="<?= Template::escape($item['id'] ?? '') ?>" placeholder="id" class="form-input" style="padding:6px 8px;font-size:13px;">
                <input type="text" name="names[]" value="<?= Template::escape($item['name'] ?? '') ?>" placeholder="系列名称" class="form-input" style="padding:6px 8px;font-size:13px;" required>
                <input type="color" name="colors[]" value="<?= Template::escape($item['color'] ?? '#6366f1') ?>" style="width:100%;height:32px;border:1px solid var(--border);border-radius:4px;cursor:pointer;">
                <input type="text" name="icons[]" value="<?= Template::escape($item['icon'] ?? '') ?>" placeholder="图标" class="form-input" style="padding:6px 8px;font-size:13px;">
                <button type="button" onclick="this.closest('.series-row').remove()" style="padding:6px;background:#fee;border:1px solid #fcc;border-radius:4px;cursor:pointer;color:#c00;">×</button>
            </div>
            <?php endforeach; ?>
            <?php if (empty($items)): ?>
            <div class="series-row" style="display:grid;grid-template-columns:120px 1fr 80px 80px 32px;gap:8px;margin-bottom:8px;align-items:center;">
                <input type="text" name="ids[]" value="" placeholder="id" class="form-input" style="padding:6px 8px;font-size:13px;">
                <input type="text" name="names[]" value="" placeholder="系列名称" class="form-input" style="padding:6px 8px;font-size:13px;" required>
                <input type="color" name="colors[]" value="#6366f1" style="width:100%;height:32px;border:1px solid var(--border);border-radius:4px;cursor:pointer;">
                <input type="text" name="icons[]" value="" placeholder="图标" class="form-input" style="padding:6px 8px;font-size:13px;">
                <button type="button" onclick="this.closest('.series-row').remove()" style="padding:6px;background:#fee;border:1px solid #fcc;border-radius:4px;cursor:pointer;color:#c00;">×</button>
            </div>
            <?php endif; ?>
        </div>

        <button type="button" id="add-row" style="margin:8px 0 16px;padding:6px 12px;background:#f5f5f5;border:1px dashed #ccc;border-radius:4px;cursor:pointer;font-size:13px;">+ 添加系列</button>

        <div style="border-top:1px solid var(--border);padding-top:16px;">
            <button type="submit" class="btn btn-primary">保存所有系列</button>
            <a href="/admin/blog" class="btn btn-outline" style="margin-left:8px;">返回博客管理</a>
        </div>
    </form>
</div>

<script>
document.getElementById('add-row').addEventListener('click', function () {
    var list = document.getElementById('series-list');
    var row = list.querySelector('.series-row');
    if (!row) return;
    var clone = row.cloneNode(true);
    clone.querySelectorAll('input[type="text"]').forEach(function (i) { i.value = ''; });
    clone.querySelector('input[type="color"]').value = '#6366f1';
    list.appendChild(clone);
});
</script>