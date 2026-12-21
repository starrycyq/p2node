<div class="admin-page">
    <div class="page-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
        <div>
            <h1 style="margin:0;font-size:1.5rem;font-weight:600;"><?= Template::escape($title) ?></h1>
            <p style="margin:4px 0 0;color:var(--text-muted);font-size:0.875rem;">
                管理知识库的阶段分类,配置存储在 <code>data/knowledge/stages.json</code>
            </p>
        </div>
        <a href="/admin/taxonomy/blog-series" class="btn btn-outline">管理博客系列 →</a>
    </div>

    <?php if ($flash = Session::getFlash('success')): ?>
    <div class="alert alert-success" style="padding:12px 16px;background:#f0fdf4;border:1px solid #86efac;border-radius:6px;margin-bottom:16px;">
        <?= Template::escape($flash) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="/admin/taxonomy/knowledge-stages">
        <?= Template::csrfField() ?>
        <div id="stages-list">
            <?php foreach ($items as $i => $item): ?>
            <div class="stage-row" style="display:grid;grid-template-columns:60px 1fr 2fr 32px;gap:8px;margin-bottom:8px;align-items:center;">
                <input type="number" name="ids[]" value="<?= (int)($item['id'] ?? 0) ?>" placeholder="ID" class="form-input" style="padding:6px 8px;font-size:13px;" min="1">
                <input type="text" name="names[]" value="<?= Template::escape($item['name'] ?? '') ?>" placeholder="阶段名称" class="form-input" style="padding:6px 8px;font-size:13px;" required>
                <input type="text" name="descs[]" value="<?= Template::escape($item['desc'] ?? '') ?>" placeholder="阶段描述" class="form-input" style="padding:6px 8px;font-size:13px;">
                <button type="button" onclick="this.closest('.stage-row').remove()" style="padding:6px;background:#fee;border:1px solid #fcc;border-radius:4px;cursor:pointer;color:#c00;">×</button>
            </div>
            <?php endforeach; ?>
            <?php if (empty($items)): ?>
            <div class="stage-row" style="display:grid;grid-template-columns:60px 1fr 2fr 32px;gap:8px;margin-bottom:8px;align-items:center;">
                <input type="number" name="ids[]" value="1" placeholder="ID" class="form-input" style="padding:6px 8px;font-size:13px;" min="1">
                <input type="text" name="names[]" value="" placeholder="阶段名称" class="form-input" style="padding:6px 8px;font-size:13px;" required>
                <input type="text" name="descs[]" value="" placeholder="阶段描述" class="form-input" style="padding:6px 8px;font-size:13px;">
                <button type="button" onclick="this.closest('.stage-row').remove()" style="padding:6px;background:#fee;border:1px solid #fcc;border-radius:4px;cursor:pointer;color:#c00;">×</button>
            </div>
            <?php endif; ?>
        </div>

        <button type="button" id="add-row" style="margin:8px 0 16px;padding:6px 12px;background:#f5f5f5;border:1px dashed #ccc;border-radius:4px;cursor:pointer;font-size:13px;">+ 添加阶段</button>

        <div style="border-top:1px solid var(--border);padding-top:16px;">
            <button type="submit" class="btn btn-primary">保存所有阶段</button>
            <a href="/admin/knowledge" class="btn btn-outline" style="margin-left:8px;">返回知识库管理</a>
        </div>
    </form>
</div>

<script>
document.getElementById('add-row').addEventListener('click', function () {
    var list = document.getElementById('stages-list');
    var row = list.querySelector('.stage-row');
    if (!row) return;
    var clone = row.cloneNode(true);
    clone.querySelectorAll('input[type="text"]').forEach(function (i) { i.value = ''; });
    var idInput = clone.querySelector('input[type="number"]');
    var maxId = 0;
    list.querySelectorAll('input[type="number"]').forEach(function (i) {
        var v = parseInt(i.value, 10);
        if (v > maxId) maxId = v;
    });
    idInput.value = maxId + 1;
    list.appendChild(clone);
});
</script>