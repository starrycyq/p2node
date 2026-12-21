<h1><i data-lucide="settings"></i> 站点设置</h1>

<div class="card">
    <form method="POST" action="/admin/settings">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <label>站点名称</label>
            <input type="text" name="site_name" value="<?= Template::escape($site['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>站点描述</label>
            <input type="text" name="site_desc" value="<?= Template::escape($site['description'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>作者</label>
            <input type="text" name="site_author" value="<?= Template::escape($site['author'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>关键词</label>
            <input type="text" name="site_keywords" value="<?= Template::escape($site['keywords'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>页脚文字</label>
            <input type="text" name="site_footer" value="<?= Template::escape($site['footer'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>修改密码（留空不修改）</label>
            <input type="password" name="password" placeholder="新密码">
        </div>
        <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存设置</button>
    </form>
</div>
