<div class="max-w-xl mx-auto px-6 py-16 md:py-24">
    <div data-aos="fade-up">
        <div class="qc-num">MESSAGE</div>
        <h1 class="qc-h2">给我留言</h1>
        <div style="width:32px;height:1px;background:var(--qc-primary);margin:12px 0 20px;"></div>
        <p class="qc-sans" style="font-size:15px;color:var(--qc-secondary);line-height:1.8;">
            有想法、有合作、有想说的话——写在这里,我都看。
        </p>
    </div>

    <div class="glow-card" style="margin-top:32px;padding:28px;" data-aos="fade-up">
        <form method="POST" action="/api/messages" id="message-form">
            <?= Template::csrfField() ?>
            <input type="hidden" name="website" value="">
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;color:var(--qc-secondary);margin-bottom:6px;">昵称</label>
                <input type="text" name="name" required maxlength="50"
                       style="width:100%;padding:10px 14px;border:1px solid var(--qc-border,#e2e8f0);border-radius:8px;font-size:14px;"
                       placeholder="怎么称呼你">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;color:var(--qc-secondary);margin-bottom:6px;">邮箱(选填)</label>
                <input type="email" name="email"
                       style="width:100%;padding:10px 14px;border:1px solid var(--qc-border,#e2e8f0);border-radius:8px;font-size:14px;"
                       placeholder="方便我回复你">
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;color:var(--qc-secondary);margin-bottom:6px;">留言</label>
                <textarea name="content" required maxlength="2000" rows="5"
                          style="width:100%;padding:10px 14px;border:1px solid var(--qc-border,#e2e8f0);border-radius:8px;font-size:14px;resize:vertical;"
                          placeholder="想说的话..."></textarea>
            </div>
            <button type="submit"
                    style="width:100%;padding:12px;background:var(--qc-primary,#6366f1);color:white;border:none;border-radius:8px;font-size:14px;font-weight:500;cursor:pointer;">
                发送留言
            </button>
        </form>
        <div id="msg-result" style="display:none;margin-top:14px;text-align:center;font-size:14px;"></div>
    </div>

    <!-- 留言墙:已回复的留言 + 站长回复(隐藏邮箱,保隐私) -->
    <?php if (!empty($messages)): ?>
    <div style="margin-top:40px;" data-aos="fade-up">
        <div class="qc-mono" style="font-size:11px;letter-spacing:0.15em;color:var(--qc-muted-foreground);margin-bottom:16px;">留言墙 · GUESTBOOK</div>
        <div class="qc-divide">
            <?php foreach ($messages as $msg): ?>
            <div style="padding:18px 0;border-bottom:1px solid var(--qc-border,#e2e8f0);">
                <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
                    <span class="qc-serif" style="font-size:15px;font-weight:600;color:var(--qc-foreground);"><?= Template::escape($msg['name']) ?></span>
                    <span class="qc-mono" style="font-size:11px;color:var(--qc-muted-foreground);"><?= Template::escape($msg['created_at']) ?></span>
                </div>
                <p class="qc-sans" style="font-size:14px;color:var(--qc-secondary);line-height:1.8;margin:0 0 10px;">
                    <?= Template::escape($msg['content']) ?>
                </p>
                <?php if (!empty($msg['reply'])): ?>
                <div style="background:var(--qc-card,#fff);border-left:3px solid var(--qc-primary,#6366f1);padding:12px 16px;border-radius:0 8px 8px 0;">
                    <div class="qc-mono" style="font-size:11px;color:var(--qc-primary);margin-bottom:4px;">站长回复</div>
                    <p class="qc-sans" style="font-size:13px;color:var(--qc-secondary);line-height:1.7;margin:0;">
                        <?= Template::escape($msg['reply']) ?>
                    </p>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <script src="/static/alpine.min.js"></script>
    <script>
    document.getElementById('message-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = this.querySelector('button');
        const result = document.getElementById('msg-result');
        btn.disabled = true;
        btn.textContent = '发送中...';
        try {
            const fd = new FormData(this);
            const res = await fetch('/api/messages', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.success) {
                result.style.display = 'block';
                result.style.color = '#10b981';
                result.textContent = '✓ 留言已收到,谢谢!';
                this.reset();
            } else {
                result.style.display = 'block';
                result.style.color = '#ef4444';
                result.textContent = data.error || '发送失败,请重试';
            }
        } catch (err) {
            result.style.display = 'block';
            result.style.color = '#ef4444';
            result.textContent = '网络错误,请重试';
        }
        btn.disabled = false;
        btn.textContent = '发送留言';
    });
    </script>
</div>
