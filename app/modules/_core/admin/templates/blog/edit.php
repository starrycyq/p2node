<h1><i data-lucide="<?= $item ? 'pencil' : 'plus' ?>"></i> <?= $item ? '编辑文章' : '新建文章' ?></h1>

<div class="card">
    <form method="POST" action="<?= $item ? '/admin/blog/edit/' . $item['id'] : '/admin/blog/create' ?>">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <label>标题</label>
            <input type="text" name="title" value="<?= Template::escape($item['title'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>内容</label>
            <textarea name="content" style="min-height: 350px; font-family: 'Consolas', 'Monaco', monospace; font-size: 0.88em;"><?= Template::escape($item['content'] ?? '') ?></textarea>
            <small><i data-lucide="info" style="width:11px;height:11px;vertical-align:middle;"></i> 支持 Markdown 格式</small>
        </div>
        <div class="form-group">
            <label>标签（逗号分隔）</label>
            <input type="text" name="tags" value="<?= Template::escape(implode(', ', $item['tags'] ?? [])) ?>">
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
            <a href="/admin/blog" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>
