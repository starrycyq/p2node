<h1><i data-lucide="<?= $item ? 'pencil' : 'plus' ?>"></i> <?= $item ? '编辑动态' : '添加动态' ?></h1>

<div class="card">
    <form method="POST" action="<?= $item ? '/admin/timeline/edit/' . $item['id'] : '/admin/timeline/create' ?>">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <label>标题</label>
            <input type="text" name="title" value="<?= Template::escape($item['title'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>日期</label>
            <input type="date" name="date" value="<?= Template::escape($item['date'] ?? date('Y-m-d')) ?>" required>
        </div>
        <div class="form-group">
            <label>类型</label>
            <select name="type">
                <option value="note" <?= ($item['type'] ?? 'note') === 'note' ? 'selected' : '' ?>>笔记</option>
                <option value="event" <?= ($item['type'] ?? '') === 'event' ? 'selected' : '' ?>>事件</option>
                <option value="milestone" <?= ($item['type'] ?? '') === 'milestone' ? 'selected' : '' ?>>里程碑</option>
            </select>
        </div>
        <div class="form-group">
            <label>内容</label>
            <textarea name="content" style="min-height: 100px;"><?= Template::escape($item['content'] ?? '') ?></textarea>
        </div>
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
            <a href="/admin/timeline" class="btn btn-secondary">取消</a>
        </div>
    </form>
</div>
