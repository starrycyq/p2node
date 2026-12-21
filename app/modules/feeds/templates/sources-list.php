<h1><i data-lucide="rss"></i> 数据源管理</h1>

<p style="font-size:13px;color:var(--text-muted,#888);margin-bottom:20px;">
    配置外部 JSON 数据源,前台 /feeds 页聚合展示。想聚合热榜就配热榜 API,想展示 API 目录就配目录接口——内容形态由你的配置决定。
</p>

<div class="card" style="margin-bottom:24px;">
    <h3 style="font-size:15px;margin-bottom:14px;">添加数据源</h3>
    <form method="POST" action="/admin/feeds/sources/create">
        <?= Template::csrfField() ?>
        <div style="display:grid;grid-template-columns:1fr 2fr;gap:12px;">
            <div class="form-group" style="margin:0;">
                <label>名称</label>
                <input type="text" name="name" placeholder="热榜" required>
            </div>
            <div class="form-group" style="margin:0;">
                <label>JSON API 地址</label>
                <input type="url" name="url" placeholder="https://example.com/api" required>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-top:12px;">
            <div class="form-group" style="margin:0;">
                <label>条目数组路径(可选)</label>
                <input type="text" name="json_path" placeholder="data 或 results">
            </div>
            <div class="form-group" style="margin:0;">
                <label>标题字段</label>
                <input type="text" name="title_field" placeholder="title">
            </div>
            <div class="form-group" style="margin:0;">
                <label>链接字段</label>
                <input type="text" name="link_field" placeholder="url">
            </div>
        </div>
        <div style="display:flex;gap:12px;margin-top:16px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 添加</button>
            <a href="/feeds" class="btn btn-secondary" target="_blank">查看聚合页 ↗</a>
        </div>
    </form>
</div>

<?php if (!empty($items)): ?>
<div class="card">
    <table>
        <thead>
            <tr><th>名称</th><th>地址</th><th>路径/字段</th><th>操作</th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $item): ?>
            <tr>
                <td style="font-weight:500;"><?= Template::escape($item['name']) ?></td>
                <td style="color:var(--primary);font-size:.82em;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                    <?= Template::escape($item['url']) ?>
                </td>
                <td style="color:var(--text-muted);font-size:.85em;">
                    <?= Template::escape($item['json_path'] ?: '顶层') ?> ·
                    <?= Template::escape($item['title_field']) ?>/<?= Template::escape($item['link_field']) ?>
                </td>
                <td>
                    <form method="POST" action="/admin/feeds/sources/delete" style="display:inline;" onsubmit="return confirm('确定删除该数据源?')">
                        <?= Template::csrfField() ?>
                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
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
    <i data-lucide="rss"></i>
    <p>还没有数据源</p>
</div>
<?php endif; ?>
