<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>安装向导 - P2Node</title>
    <link rel="stylesheet" href="/themes/default/assets/style.css">
    <script src="/themes/default/assets/icons.js"></script>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: var(--bg);
        }

        .install-box {
            width: 100%;
            max-width: 420px;
        }

        .install-hero {
            text-align: center;
            padding: 32px 0 24px;
        }

        .install-hero .icon {
            font-size: 2.5em;
            margin-bottom: 8px;
        }

        .install-hero h1 {
            font-size: 1.6em;
            font-weight: 800;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .install-hero h1 span {
            color: var(--primary);
        }

        .install-hero p {
            color: var(--text-muted);
            font-size: 0.92em;
        }

        .install-card {
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border);
        }

        .install-card .btn {
            width: 100%;
            justify-content: center;
            padding: 11px;
            margin-top: 8px;
        }

        .install-footer {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.82em;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="install-box">
        <div class="install-hero">
            <div class="icon"><span style="color: var(--primary);">◈</span></div>
            <h1>P2<span>Node</span></h1>
            <p>去中心化个人服务器 · 安装向导</p>
        </div>
        <div class="install-card">
            <form method="POST" action="/install">
                <?= Template::csrfField() ?>
                <div class="form-group">
                    <label>站点名称</label>
                    <input type="text" name="site_name" value="我的个人空间" required>
                </div>
                <div class="form-group">
                    <label>站点描述</label>
                    <input type="text" name="site_desc" value="欢迎来到我的个人主页">
                </div>
                <div class="form-group">
                    <label>管理员密码</label>
                    <input type="password" name="password" placeholder="设置后台登录密码" required>
                    <small>请设置一个安全的密码</small>
                </div>
                <button type="submit" class="btn">开始安装</button>
            </form>
        </div>
        <p class="install-footer">P2Node v2.0 · 零依赖 · AI 友好</p>
    </div>
</body>

</html>
