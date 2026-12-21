<h1><i data-lucide="file"></i> 页面管理</h1>

<div class="card">
    <h3 style="font-size: 0.92em; font-weight: 600; margin-bottom: 14px; display: flex; align-items: center; gap: 6px;"><i data-lucide="user" style="width:16px;height:16px;color:var(--primary);"></i> 关于页面</h3>
    <form method="POST" action="/admin/pages/about">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <textarea name="content" style="min-height: 250px; font-family: 'Consolas', 'Monaco', monospace; font-size: 0.88em;"><?= Template::escape($about ?? '') ?></textarea>
            <small><i data-lucide="info" style="width:11px;height:11px;vertical-align:middle;"></i> 支持 Markdown 格式</small>
        </div>
        <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
    </form>
</div>
