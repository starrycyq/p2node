<h1><i data-lucide="book-open"></i> <?= $article ? '编辑文章' : '新建文章' ?></h1>

<div class="card">
    <form method="POST" action="<?= $article ? '/admin/knowledge/edit/' . $article['id'] : '/admin/knowledge/create' ?>">
        <?= Template::csrfField() ?>

        <div class="form-group">
            <label>标题</label>
            <input type="text" name="title" value="<?= Template::escape($article['title'] ?? '') ?>" required style="width: 100%; padding: 8px 12px; border: 1px solid var(--border); border-radius: 6px; font-size: 0.9em;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div class="form-group">
                <label>阶段</label>
                <select name="stage" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border); border-radius: 6px;">
                    <?php foreach ($stageMap as $sid => $sname): ?>
                    <option value="<?= $sid ?>" <?= ($article['stage'] ?? 1) == $sid ? 'selected' : '' ?>><?= $sname ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>分类</label>
                <input type="text" name="category" value="<?= Template::escape($article['category'] ?? '') ?>" placeholder="例如：01_认知演进" style="width: 100%; padding: 8px 12px; border: 1px solid var(--border); border-radius: 6px; font-size: 0.9em;">
            </div>
        </div>

        <div class="form-group">
            <label>内容 (Markdown)</label>
            <textarea name="content" rows="25" style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 6px; font-family: monospace; font-size: 0.85em; line-height: 1.6;"><?= Template::escape($article['content'] ?? '') ?></textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 16px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
            <a href="/admin/knowledge" class="btn btn-secondary">取消</a>
            <?php if ($article): ?>
            <a href="/knowledge/article/<?= $article['stage'] ?>/<?= $article['id'] ?>" target="_blank" class="btn btn-secondary">预览</a>
            <?php endif; ?>
        </div>
    </form>
</div>
