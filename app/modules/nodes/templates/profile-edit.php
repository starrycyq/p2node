<h1><i data-lucide="network"></i> 节点公告</h1>

<p style="font-size:13px;color:var(--text-muted,#888);margin-bottom:20px;">
    其他 P2Node 站点通过 <code>/nodes.json</code> 拉取这份公告来发现你。公开后,你的站点会出现在别人的关系图里。
</p>

<div class="card">
    <form method="POST" action="/admin/nodes/profile">
        <?= Template::csrfField() ?>
        <div class="form-group">
            <label>节点名称</label>
            <input type="text" name="name" value="<?= Template::escape($profile['name'] ?? '') ?>" placeholder="我的站点">
        </div>
        <div class="form-group">
            <label>节点地址</label>
            <input type="text" name="url" value="<?= Template::escape($profile['url'] ?? '') ?>" placeholder="https://example.com">
        </div>
        <div class="form-group">
            <label>一句话介绍</label>
            <input type="text" name="description" value="<?= Template::escape($profile['description'] ?? '') ?>" placeholder="这个站是关于什么的">
        </div>
        <div class="form-group">
            <label>主题(可选)</label>
            <input type="text" name="theme" value="<?= Template::escape($profile['theme'] ?? '') ?>" placeholder="default / magazine / qingcheng">
        </div>
        <div class="form-group">
            <label style="display:flex;align-items:center;gap:8px;">
                <input type="checkbox" name="announce" value="1" <?= !empty($announce) ? 'checked' : '' ?>>
                公开节点公告(允许其他站点拉取 /nodes.json)
            </label>
        </div>
        <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存公告</button>
        <a href="/network" class="btn btn-secondary">查看网络页</a>
    </form>
</div>
