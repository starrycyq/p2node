<h1><i data-lucide="file-text"></i> 简历管理</h1>

<div class="card">
    <form method="POST" action="/admin/resume">
        <?= Template::csrfField() ?>
        <h3 style="font-size: 0.92em; font-weight: 600; margin-bottom: 14px; display: flex; align-items: center; gap: 6px;"><i data-lucide="user" style="width:16px;height:16px;color:var(--primary);"></i> 基本信息</h3>
        <div class="form-group">
            <label>姓名</label>
            <input type="text" name="name" value="<?= Template::escape($resume['name'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>职位/头衔</label>
            <input type="text" name="job_title" value="<?= Template::escape($resume['title'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>个人简介</label>
            <textarea name="bio" style="min-height: 70px;"><?= Template::escape($resume['bio'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>头像 URL</label>
            <input type="text" name="avatar" value="<?= Template::escape($resume['avatar'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label>技能（逗号分隔）</label>
            <input type="text" name="skills" value="<?= Template::escape(implode(', ', $resume['skills'] ?? [])) ?>">
        </div>

        <h3 style="font-size: 0.92em; font-weight: 600; margin: 18px 0 14px; display: flex; align-items: center; gap: 6px;"><i data-lucide="briefcase" style="width:16px;height:16px;color:var(--primary);"></i> 工作经历</h3>
        <div id="experience-list">
            <?php if (!empty($resume['experience'])): ?>
            <?php foreach ($resume['experience'] as $i => $exp): ?>
            <div class="experience-item" style="padding: 10px; border: 1px solid var(--border); border-radius: var(--radius-sm); margin-bottom: 10px; position: relative;">
                <button type="button" onclick="this.parentElement.remove()" style="position: absolute; top: 6px; right: 6px; background: none; border: none; color: var(--text-muted); cursor: pointer;"><i data-lucide="x" style="width:14px;height:14px;"></i></button>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="form-group"><label>公司</label><input type="text" name="exp_company[]" value="<?= Template::escape($exp['company'] ?? '') ?>"></div>
                    <div class="form-group"><label>职位</label><input type="text" name="exp_position[]" value="<?= Template::escape($exp['position'] ?? '') ?>"></div>
                </div>
                <div class="form-group"><label>时间</label><input type="text" name="exp_period[]" value="<?= Template::escape($exp['period'] ?? '') ?>" placeholder="2020-2023"></div>
                <div class="form-group"><label>描述</label><textarea name="exp_desc[]" style="min-height: 50px;"><?= Template::escape($exp['description'] ?? '') ?></textarea></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="addExperience()"><i data-lucide="plus" style="width:13px;height:13px;"></i> 添加工作经历</button>

        <h3 style="font-size: 0.92em; font-weight: 600; margin: 18px 0 14px; display: flex; align-items: center; gap: 6px;"><i data-lucide="graduation-cap" style="width:16px;height:16px;color:var(--primary);"></i> 教育背景</h3>
        <div id="education-list">
            <?php if (!empty($resume['education'])): ?>
            <?php foreach ($resume['education'] as $i => $edu): ?>
            <div class="education-item" style="padding: 10px; border: 1px solid var(--border); border-radius: var(--radius-sm); margin-bottom: 10px; position: relative;">
                <button type="button" onclick="this.parentElement.remove()" style="position: absolute; top: 6px; right: 6px; background: none; border: none; color: var(--text-muted); cursor: pointer;"><i data-lucide="x" style="width:14px;height:14px;"></i></button>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                    <div class="form-group"><label>学校</label><input type="text" name="edu_school[]" value="<?= Template::escape($edu['school'] ?? '') ?>"></div>
                    <div class="form-group"><label>专业</label><input type="text" name="edu_major[]" value="<?= Template::escape($edu['major'] ?? '') ?>"></div>
                </div>
                <div class="form-group"><label>时间</label><input type="text" name="edu_period[]" value="<?= Template::escape($edu['period'] ?? '') ?>" placeholder="2016-2020"></div>
            </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" onclick="addEducation()"><i data-lucide="plus" style="width:13px;height:13px;"></i> 添加教育背景</button>

        <div style="margin-top: 18px;">
            <button type="submit" class="btn"><i data-lucide="check" style="width:14px;height:14px;"></i> 保存简历</button>
        </div>
    </form>
</div>

<script>
function addExperience() {
    const html = `<div class="experience-item" style="padding: 10px; border: 1px solid var(--border); border-radius: var(--radius-sm); margin-bottom: 10px; position: relative;">
        <button type="button" onclick="this.parentElement.remove()" style="position: absolute; top: 6px; right: 6px; background: none; border: none; color: var(--text-muted); cursor: pointer;"><i data-lucide="x" style="width:14px;height:14px;"></i></button>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <div class="form-group"><label>公司</label><input type="text" name="exp_company[]"></div>
            <div class="form-group"><label>职位</label><input type="text" name="exp_position[]"></div>
        </div>
        <div class="form-group"><label>时间</label><input type="text" name="exp_period[]" placeholder="2020-2023"></div>
        <div class="form-group"><label>描述</label><textarea name="exp_desc[]" style="min-height: 50px;"></textarea></div>
    </div>`;
    document.getElementById('experience-list').insertAdjacentHTML('beforeend', html);
    lucide.createIcons();
}
function addEducation() {
    const html = `<div class="education-item" style="padding: 10px; border: 1px solid var(--border); border-radius: var(--radius-sm); margin-bottom: 10px; position: relative;">
        <button type="button" onclick="this.parentElement.remove()" style="position: absolute; top: 6px; right: 6px; background: none; border: none; color: var(--text-muted); cursor: pointer;"><i data-lucide="x" style="width:14px;height:14px;"></i></button>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
            <div class="form-group"><label>学校</label><input type="text" name="edu_school[]"></div>
            <div class="form-group"><label>专业</label><input type="text" name="edu_major[]"></div>
        </div>
        <div class="form-group"><label>时间</label><input type="text" name="edu_period[]" placeholder="2016-2020"></div>
    </div>`;
    document.getElementById('education-list').insertAdjacentHTML('beforeend', html);
    lucide.createIcons();
}
</script>
