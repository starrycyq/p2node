<h1><i data-lucide="folder-open"></i> 文件管理</h1>

<div class="card" style="margin-bottom: 14px;">
    <form method="POST" action="/admin/files/upload" enctype="multipart/form-data" style="display: flex; gap: 10px; align-items: flex-end;">
        <?= Template::csrfField() ?>
        <div class="form-group" style="flex: 1; margin-bottom: 0;">
            <label>选择文件</label>
            <input type="file" name="file" required>
        </div>
        <button type="submit" class="btn"><i data-lucide="upload" style="width:14px;height:14px;"></i> 上传</button>
    </form>
</div>

<?php if (!empty($files)): ?>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>文件名</th>
                <th>大小</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($files as $file): ?>
            <tr>
                <td style="display: flex; align-items: center; gap: 6px;"><i data-lucide="file" style="width:14px;height:14px;color:var(--text-muted);"></i> <?= Template::escape($file) ?></td>
                <td style="color: var(--text-muted); font-size: 0.82em;"><?= round(filesize(DATA_DIR . '/uploads/' . $file) / 1024, 1) ?> KB</td>
                <td>
                    <a href="/files/download/<?= urlencode($file) ?>" class="btn btn-sm btn-secondary"><i data-lucide="download" style="width:12px;height:12px;"></i></a>
                    <form method="POST" action="/admin/files/delete" style="display:inline;" onsubmit="return confirm('确定删除？')">
                        <?= Template::csrfField() ?>
                        <input type="hidden" name="file" value="<?= Template::escape($file) ?>">
                        <button type="submit" class="btn btn-sm btn-danger"><i data-lucide="trash-2" style="width:12px;height:12px;"></i></button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else: ?>
<div class="card empty">
    <i data-lucide="folder-open"></i>
    <p>还没有文件</p>
</div>
<?php endif; ?>
