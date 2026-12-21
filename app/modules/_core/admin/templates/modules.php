<h1><i data-lucide="puzzle"></i> 模块管理</h1>

<form method="POST" action="/admin/modules">
    <?= Template::csrfField() ?>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 10px;">
        <?php foreach ($allModules as $name => $meta): ?>
        <?php if (isset($meta['core']) && $meta['core']) continue; ?>
        <div class="card" style="margin-bottom: 0;">
            <div class="checkbox-group">
                <input type="hidden" name="modules[<?= Template::escape($name) ?>][enabled]" value="0">
                <input type="checkbox" id="mod_<?= Template::escape($name) ?>" name="modules[<?= Template::escape($name) ?>][enabled]" value="1" <?= (Config::get("modules.$name.enabled", false)) ? 'checked' : '' ?>>
                <label for="mod_<?= Template::escape($name) ?>" style="font-weight: 600; display: flex; align-items: center; gap: 5px;">
                    <i data-lucide="<?= Template::escape($meta['lucide'] ?? 'circle') ?>" style="width:14px;height:14px;color:var(--primary);"></i>
                    <?= Template::escape($meta['title'] ?? $name) ?>
                </label>
            </div>
            <p style="color: var(--text-muted); font-size: 0.78em; margin-left: 24px;"><?= Template::escape($meta['description'] ?? '') ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <div style="margin-top: 16px;">
        <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存设置</button>
    </div>
</form>
