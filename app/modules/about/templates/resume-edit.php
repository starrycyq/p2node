<h1><i data-lucide="user"></i> 简历数据</h1>

<p style="font-size:13px;color:var(--text-muted,#888);margin-bottom:20px;">
    「关于」页面直接消费这份数据。原 resume 模块已并入 about——编辑入口在这里。
</p>

<div class="card">
    <form method="POST" action="/admin/about/resume">
        <?= Template::csrfField() ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div class="form-group" style="margin:0;">
                <label>姓名</label>
                <input type="text" name="name" value="<?= Template::escape($resume['name'] ?? '') ?>">
            </div>
            <div class="form-group" style="margin:0;">
                <label>头衔</label>
                <input type="text" name="job_title" value="<?= Template::escape($resume['title'] ?? '') ?>">
            </div>
        </div>
        <div class="form-group">
            <label>头像 URL(可选)</label>
            <input type="text" name="avatar" value="<?= Template::escape($resume['avatar'] ?? '') ?>" placeholder="https://...">
        </div>
        <div class="form-group">
            <label>简介</label>
            <textarea name="bio" rows="3" style="width:100%;"><?= Template::escape($resume['bio'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>技能(逗号分隔)</label>
            <input type="text" name="skills" value="<?= Template::escape(implode(', ', $resume['skills'] ?? [])) ?>" placeholder="PHP, Node.js, 写作">
        </div>

        <div style="margin-top:24px;padding-top:16px;border-top:1px solid var(--qc-border,#e2e8f0);">
            <h3 style="font-size:14px;margin-bottom:12px;">工作经历</h3>
            <?php foreach (($resume['experience'] ?? []) as $i => $exp): ?>
            <div style="display:grid;grid-template-columns:1.2fr .8fr 1fr 2fr;gap:8px;margin-bottom:8px;">
                <input type="text" name="experience[<?= $i ?>][company]" value="<?= Template::escape($exp['company'] ?? '') ?>" placeholder="公司">
                <input type="text" name="experience[<?= $i ?>][position]" value="<?= Template::escape($exp['position'] ?? '') ?>" placeholder="职位">
                <input type="text" name="experience[<?= $i ?>][period]" value="<?= Template::escape($exp['period'] ?? '') ?>" placeholder="2020-2023">
                <input type="text" name="experience[<?= $i ?>][desc]" value="<?= Template::escape($exp['desc'] ?? '') ?>" placeholder="做了什么">
            </div>
            <?php endforeach; ?>
            <div style="display:grid;grid-template-columns:1.2fr .8fr 1fr 2fr;gap:8px;">
                <input type="text" name="experience[<?= count($resume['experience'] ?? []) ?>][company]" placeholder="公司">
                <input type="text" name="experience[<?= count($resume['experience'] ?? []) ?>][position]" placeholder="职位">
                <input type="text" name="experience[<?= count($resume['experience'] ?? []) ?>][period]" placeholder="2020-2023">
                <input type="text" name="experience[<?= count($resume['experience'] ?? []) ?>][desc]" placeholder="做了什么">
            </div>

            <h3 style="font-size:14px;margin:20px 0 12px;">教育背景</h3>
            <?php foreach (($resume['education'] ?? []) as $i => $edu): ?>
            <div style="display:grid;grid-template-columns:1.2fr 1fr 1fr .8fr;gap:8px;margin-bottom:8px;">
                <input type="text" name="education[<?= $i ?>][school]" value="<?= Template::escape($edu['school'] ?? '') ?>" placeholder="学校">
                <input type="text" name="education[<?= $i ?>][major]" value="<?= Template::escape($edu['major'] ?? '') ?>" placeholder="专业">
                <input type="text" name="education[<?= $i ?>][period]" value="<?= Template::escape($edu['period'] ?? '') ?>" placeholder="2016-2020">
                <input type="text" name="education[<?= $i ?>][degree]" value="<?= Template::escape($edu['degree'] ?? '') ?>" placeholder="学位">
            </div>
            <?php endforeach; ?>
            <div style="display:grid;grid-template-columns:1.2fr 1fr 1fr .8fr;gap:8px;">
                <input type="text" name="education[<?= count($resume['education'] ?? []) ?>][school]" placeholder="学校">
                <input type="text" name="education[<?= count($resume['education'] ?? []) ?>][major]" placeholder="专业">
                <input type="text" name="education[<?= count($resume['education'] ?? []) ?>][period]" placeholder="2016-2020">
                <input type="text" name="education[<?= count($resume['education'] ?? []) ?>][degree]" placeholder="学位">
            </div>
        </div>

        <div style="display:flex;gap:8px;margin-top:24px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存</button>
            <a href="/about" class="btn btn-secondary" target="_blank">预览 ↗</a>
        </div>
    </form>
</div>
