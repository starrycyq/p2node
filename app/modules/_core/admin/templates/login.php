<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>登录 - P2Node</title>
    <link rel="stylesheet" href="/static/fonts.css">
    <?php
    $_adminTheme = $theme['name'] ?? 'default';
    if (!file_exists(APP_DIR . "/themes/{$_adminTheme}/assets/admin.css")) {
        $_adminTheme = 'default';
    }
    ?>
    <link rel="stylesheet" href="/themes/<?= Template::escape($_adminTheme) ?>/assets/admin.css">
    <script src="/themes/default/assets/icons.js"></script>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: var(--bg);
        }

        .login-box {
            width: 100%;
            max-width: 360px;
        }

        .login-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: 32px 28px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border);
            text-align: center;
        }

        .login-card h2 {
            font-size: 1.1em;
            font-weight: 700;
            margin-bottom: 3px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .login-card h2 i {
            color: var(--primary);
        }

        .login-card .subtitle {
            color: var(--text-muted);
            font-size: 0.82em;
            margin-bottom: 22px;
        }

        .login-card .form-group {
            text-align: left;
        }

        .login-card .btn {
            width: 100%;
            justify-content: center;
            padding: 9px;
        }

        .login-card .back {
            margin-top: 14px;
        }

        .login-card .back a {
            color: var(--text-muted);
            font-size: 0.82em;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .login-card .back a:hover {
            color: var(--primary);
        }
    </style>
</head>

<body>
    <div class="login-box">
        <div class="login-card">
            <h2><i data-lucide="hexagon" style="width:22px;height:22px;stroke-width:2.5;"></i> P2Node</h2>
            <p class="subtitle">后台管理登录</p>
            <?php $error = Session::getFlash('error');
            if ($error): ?>
                <div class="alert alert-error" style="text-align: left; margin-bottom: 14px;"><i data-lucide="alert-circle"></i> <?= Template::escape($error) ?></div>
            <?php endif; ?>
            <form method="POST" action="/admin/login">
                <?= Template::csrfField() ?>
                <div class="form-group">
                    <label>密码</label>
                    <input type="password" name="password" autofocus placeholder="输入管理员密码">
                </div>
                <button type="submit" class="btn"><i data-lucide="log-in"></i> 登录</button>
            </form>
            <div class="back"><a href="/"><i data-lucide="arrow-left" style="width:14px;height:14px;"></i> 返回首页</a></div>
        </div>
    </div>
</body>

</html>
