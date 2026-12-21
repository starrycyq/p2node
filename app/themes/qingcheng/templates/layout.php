<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Template::escape($title ?? '') ?> - <?= Template::escape($site['name'] ?? 'P2Node') ?></title>
    <meta name="description" content="<?= Template::escape($site['description'] ?? '') ?>">
    <meta name="keywords" content="<?= Template::escape($site['keywords'] ?? '') ?>">
    <meta name="author" content="<?= Template::escape($site['author'] ?? '') ?>">
    <meta name="theme-color" content="#9F1239">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%239F1239'/%3E%3Ctext x='16' y='22' text-anchor='middle' font-family='serif' font-size='16' font-weight='bold' fill='%23F4EFE3'%3E%E8%AF%9A%3C/text%3E%3C/svg%3E">

    <!-- ===== QingCheng CSS ===== -->
    <link rel="stylesheet" href="/themes/qingcheng/tokens.css?v=2">
    <link rel="stylesheet" href="/themes/qingcheng/components.css?v=2">
    <link rel="stylesheet" href="/themes/qingcheng/prose.css?v=2">
    <link rel="stylesheet" href="/themes/qingcheng/floating-tools.css?v=2">

    <!-- ===== 本地字体(Noto Sans SC + Inter) ===== -->
    <link rel="stylesheet" href="/static/fonts.css">

    <!-- ===== 框架依赖:Tailwind CSS (本地 browser 版) ===== -->
    <script src="/static/tailwind.min.js"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: {
                        50: '#FBF3F5', 100: '#F7E6EB', 200: '#ECC3CE', 300: '#DD9AAD',
                        400: '#C95E7D', 500: '#9F1239', 600: '#8A0E30', 700: '#730A28',
                        800: '#5E0820', 900: '#4A0619'
                    },
                    purple: {
                        50: '#F4EFE3', 100: '#EAE2CF', 200: '#D9CFB8', 300: '#C5B89E',
                        400: '#9F8A6E', 500: '#6B6357', 600: '#3F4A52', 700: '#2C353B',
                        800: '#1C1917', 900: '#14110E'
                    },
                    pink: {
                        50: '#FBF3F5', 100: '#F7E6EB', 200: '#ECC3CE', 300: '#DD9AAD',
                        400: '#C95E7D', 500: '#9F1239', 600: '#8A0E30', 700: '#730A28',
                        800: '#5E0820', 900: '#4A0619'
                    }
                },
                fontFamily: {
                    sans: ['Noto Sans SC', 'Inter', 'system-ui', 'sans-serif'],
                    serif: ['Noto Serif SC', 'Source Han Serif SC', 'Songti SC', 'serif'],
                    mono: ['JetBrains Mono', 'Fira Code', 'ui-monospace', 'monospace'],
                },
            }
        }
    }
    </script>

    <!-- ===== 框架依赖:AOS / Alpine / Lucide ===== -->
    <link href="/static/aos.css" rel="stylesheet">
    <script defer src="/static/alpine.min.js"></script>
    <script src="/static/lucide.min.js"></script>

    <!-- ===== QingCheng: 重定义老模块模板的自定义类 ===== -->
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }

        /* ---- body:纯宣纸米白,移除 mesh gradient ---- */
        body {
            background-color: var(--qc-background);
            color: var(--qc-foreground);
        }

        /* ---- floating-tools.html 用到的 shadcn 风格文字色兜底 ---- */
        .text-foreground { color: var(--qc-foreground); }
        .text-muted-foreground { color: var(--qc-muted-foreground); }

        /* ---- .gradient-text:纯浓墨,不用渐变文字 ---- */
        .gradient-text {
            background: none;
            -webkit-text-fill-color: unset;
            color: var(--qc-foreground);
        }

        /* ---- .glow-card: QingCheng 卡片 ---- */
        .glow-card {
            position: relative;
            background: var(--qc-card);
            border: 1px solid var(--qc-border);
            border-radius: var(--qc-radius-md);
            transition: border-color 200ms cubic-bezier(.2,.8,.2,1), box-shadow 200ms cubic-bezier(.2,.8,.2,1);
        }
        .glow-card::before { content: none; }
        .glow-card:hover {
            border-color: var(--qc-primary);
            transform: none;
            box-shadow: 0 1px 0 0 var(--qc-primary);
        }

        /* ---- .hero-gradient:宣纸底,仅留极淡米褐噪点 ---- */
        .hero-gradient {
            position: relative;
            background: var(--qc-background);
            overflow: hidden;
        }
        .hero-gradient::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23D9CFB8' fill-opacity='0.5'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.15;
            pointer-events: none;
        }

        /* ---- .pulse-glow:静态朱砂细线,移除动画 ---- */
        .pulse-glow {
            animation: none;
            box-shadow: 0 0 0 1px var(--qc-primary);
        }

        /* ---- .gradient-border:米褐边,hover 转朱砂 ---- */
        .gradient-border {
            position: relative;
            background: var(--qc-card);
            border: 1px solid var(--qc-border);
            border-radius: var(--qc-radius-md);
            transition: border-color 200ms cubic-bezier(.2,.8,.2,1);
        }
        .gradient-border::before { content: none; }
        .gradient-border:hover { border-color: var(--qc-primary); }

        /* ---- .float:保留动画但幅度减半 ---- */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-7px) rotate(1deg); }
            66% { transform: translateY(-4px) rotate(-0.5deg); }
        }
        .float { animation: float 6s ease-in-out infinite; }
        .float-delay { animation: float 8s ease-in-out 2s infinite; }
        .float-slow { animation: float 10s ease-in-out 4s infinite; }

        /* ---- .glass:宣纸半透 + 模糊 + 米褐底线 ---- */
        .glass {
            background: rgba(244, 239, 227, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid transparent;
            border-bottom: 1px solid var(--qc-border);
        }

        /* ---- .shimmer:改为米褐扫光 ---- */
        .shimmer {
            background: linear-gradient(90deg, transparent 0%, rgba(217, 207, 184, 0.45) 50%, transparent 100%);
            background-size: 200% 100%;
            animation: shimmer 2s infinite;
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* ---- header 滚动态 ---- */
        .qc-header-scrolled {
            background: rgba(244, 239, 227, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--qc-border);
        }

        /* ---- 移除老的 orb / cursor-glow 装饰(若老模板渲染了) ---- */
        .orb, .cursor-glow { display: none !important; }

        /* ---- 减少动效 ---- */
        @media (prefers-reduced-motion: reduce) {
            .float, .float-delay, .float-slow, .shimmer { animation: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col antialiased">
    <?php
    // 品牌名: 从站点配置读取
    $brandName = $site['name'] ?? 'P2Node';

    // 页脚导航:跳过 portfolio,均分两列
    $footerNav = [];
    foreach ($navModules as $name => $meta) {
        if ($name === 'portfolio') continue;
        $footerNav[$name] = $meta;
    }
    $half = (int) ceil(count($footerNav) / 2);
    $footerNavLeft  = array_slice($footerNav, 0, $half, true);
    $footerNavRight = array_slice($footerNav, $half, null, true);
    ?>

    <!-- ===== QingCheng 导航 ===== -->
    <header x-data="{ scrolled: false, mobileOpen: false }"
            @scroll.window="scrolled = (window.scrollY > 20)"
            :class="scrolled ? 'qc-header-scrolled' : ''"
            class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
        <div class="max-w-[1200px] mx-auto px-6 h-16 flex items-center justify-between">
            <!-- 品牌:朱砂印章 + 宋体站名 -->
            <a href="/" class="flex items-center gap-3">
                <span class="qc-seal" aria-hidden="true"><?= Template::escape($theme['brand_char'] ?? mb_substr($brandName, 0, 1)) ?></span>
                <span class="qc-serif" style="font-weight:700;letter-spacing:0.04em;"><?= Template::escape($brandName) ?></span>
            </a>

            <!-- 桌面导航 -->
            <nav class="hidden md:flex items-center gap-8" style="font-size:14px;">
                <?php foreach ($navModules as $name => $meta): ?>
                <?php if ($name === 'portfolio') continue; ?>
                <a href="/<?= $name === 'home' ? '' : $name ?>"
                   class="qc-nav-link"
                   data-active="<?= ($currentModule ?? '') === $name ? 'true' : 'false' ?>">
                    <?= Template::escape($meta['title'] ?? $name) ?>
                </a>
                <?php endforeach; ?>
            </nav>

            <!-- 移动端汉堡 -->
            <button @click="mobileOpen = !mobileOpen"
                    class="md:hidden inline-flex items-center justify-center w-10 h-10"
                    style="color: var(--qc-foreground);"
                    aria-label="菜单">
                <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- 移动端菜单 -->
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden"
             style="background: rgba(244, 239, 227, 0.95); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border-bottom: 1px solid var(--qc-border);">
            <div class="max-w-[1200px] mx-auto px-6 py-4 flex flex-col gap-1">
                <?php foreach ($navModules as $name => $meta): ?>
                <?php if ($name === 'portfolio') continue; ?>
                <a href="/<?= $name === 'home' ? '' : $name ?>"
                   class="qc-nav-link py-2"
                   style="font-size:14px;"
                   data-active="<?= ($currentModule ?? '') === $name ? 'true' : 'false' ?>">
                    <?= Template::escape($meta['title'] ?? $name) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <!-- 固定导航占位 -->
    <div class="h-16"></div>

    <!-- ===== 主内容 ===== -->
    <main class="flex-1">
        <?= $content ?>
    </main>

    <!-- ===== QingCheng 页脚 ===== -->
    <footer style="border-top: 1px solid var(--qc-border); margin-top: 96px;">
        <div class="max-w-[1200px] mx-auto px-6 py-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-10">
                <!-- 品牌区 -->
                <div class="col-span-2 md:col-span-1">
                    <a href="/" class="flex items-center gap-3 mb-4">
                        <span class="qc-seal" aria-hidden="true"><?= Template::escape($theme['brand_char'] ?? mb_substr($brandName, 0, 1)) ?></span>
                        <span class="qc-serif" style="font-weight:700;letter-spacing:0.04em;"><?= Template::escape($brandName) ?></span>
                    </a>
                    <p class="qc-sans" style="font-size:13px; line-height:1.7; color:var(--qc-muted-foreground);">
                        <?= Template::escape($site['description'] ?? '') ?>
                    </p>
                </div>

                <!-- 导航列 1 -->
                <div>
                    <h4 class="qc-mono" style="font-size:11px; letter-spacing:0.2em; color:var(--qc-muted-foreground); text-transform:uppercase; margin-bottom:16px;">导航</h4>
                    <ul class="space-y-3">
                        <?php foreach ($footerNavLeft as $name => $meta): ?>
                        <li>
                            <a href="/<?= $name === 'home' ? '' : $name ?>"
                               class="qc-underline qc-sans"
                               style="font-size:13px; color:var(--qc-muted-foreground);">
                                <?= Template::escape($meta['title'] ?? $name) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- 导航列 2 -->
                <div>
                    <h4 class="qc-mono" style="font-size:11px; letter-spacing:0.2em; color:var(--qc-muted-foreground); text-transform:uppercase; margin-bottom:16px;">更多</h4>
                    <ul class="space-y-3">
                        <?php foreach ($footerNavRight as $name => $meta): ?>
                        <li>
                            <a href="/<?= $name === 'home' ? '' : $name ?>"
                               class="qc-underline qc-sans"
                               style="font-size:13px; color:var(--qc-muted-foreground);">
                                <?= Template::escape($meta['title'] ?? $name) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- 系统列 -->
                <div>
                    <h4 class="qc-mono" style="font-size:11px; letter-spacing:0.2em; color:var(--qc-muted-foreground); text-transform:uppercase; margin-bottom:16px;">系统</h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="/about" class="qc-underline qc-sans" style="font-size:13px; color:var(--qc-muted-foreground);">关于本站</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- 底部 bar -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4"
                 style="margin-top:48px; padding-top:24px; border-top:1px solid var(--qc-border);">
                <p class="qc-mono" style="font-size:12px; color:var(--qc-muted-foreground);">
                    <?= Template::escape($site['footer'] ?? ('© ' . date('Y') . ' P2Node. All rights reserved.')) ?>
                </p>
                <p class="qc-mono" style="font-size:12px; color:var(--qc-muted-foreground);">
                    Powered by P2Node · QingCheng 主题
                </p>
            </div>
        </div>
    </footer>

    <!-- ===== 悬浮工具 ===== -->
    <?php include __DIR__ . '/../floating-tools.html'; ?>

    <!-- ===== Scripts ===== -->
    <script src="/static/aos.js"></script>
    <script src="/themes/qingcheng/floating-tools.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 80,
            delay: 100
        });
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            lucide.createIcons();
        }
        if (window.initQingchengFloatingTools) window.initQingchengFloatingTools();
    </script>
</body>
</html>
