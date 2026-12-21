<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Template::escape($title ?? '') ?> - <?= Template::escape($site['name'] ?? 'P2Node') ?></title>
    <meta name="description" content="<?= Template::escape($site['description'] ?? '') ?>">
    <meta name="keywords" content="<?= Template::escape($site['keywords'] ?? '') ?>">
    <meta name="author" content="<?= Template::escape($site['author'] ?? '') ?>">
    <meta name="theme-color" content="#6366f1">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%236366f1'/%3E%3Ctext x='16' y='21' text-anchor='middle' font-family='Georgia,serif' font-size='13' font-weight='bold' fill='white'%3EP%3C/text%3E%3C/svg%3E">
    <link rel="icon" type="image/png" sizes="192x192" href="/static/icons/p2node-192.png">
    <!-- PWA:添加到主屏幕后,站点即成为手机上的 app(数据仍在自己机器上) -->
    <link rel="manifest" href="/manifest.json">

    <!-- Fonts (本地化,离线可用) -->
    <link rel="stylesheet" href="/static/fonts/fonts.css">

    <!-- Tailwind CSS (本地) -->
    <script src="/static/tailwind.min.js"></script>
    <script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: {
                        50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                        400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                        800: '#3730a3', 900: '#312e81'
                    }
                },
                fontFamily: {
                    sans: ['Inter', 'Noto Sans SC', 'system-ui', 'sans-serif'],
                },
            }
        }
    }
    </script>

    <!-- AOS Animation Library -->
    <link href="/static/aos.css" rel="stylesheet">

    <!-- Compatibility CSS for legacy modules -->
    <link rel="stylesheet" href="/themes/default/assets/compat.css">

    <!-- Alpine.js -->
    <script defer src="/static/alpine.min.js"></script>

    <!-- Custom Styles -->
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }

        /* ===== Clean Background (Linear/Stripe style) ===== */
        body {
            background: #fafafa;
        }

        /* ===== Gradient Text (restrained, solid dark) ===== */
        .gradient-text {
            color: #1e1b4b;
        }

        /* ===== Glass Navbar ===== */
        .glass {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #e5e7eb;
        }

        /* ===== Restrained Cards ===== */
        .glow-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .glow-card:hover {
            border-color: #c7d2fe;
            box-shadow: 0 1px 3px rgba(99, 102, 241, 0.08);
        }

        /* ===== Hero Section (clean) ===== */
        .hero-gradient {
            background: #fafafa;
        }

        /* ===== Floating Animation (subtle, kept for decoration) ===== */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .float { animation: float 6s ease-in-out infinite; }
        .float-delay { animation: float 8s ease-in-out 2s infinite; }
        .float-slow { animation: float 10s ease-in-out 4s infinite; }

        /* ===== Simple Border ===== */
        .gradient-border {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
        }

        /* Article content */
        .article-content h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 2.5rem;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e5e7eb;
        }
        .article-content h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-top: 2rem;
            margin-bottom: 0.75rem;
        }
        .article-content p {
            margin-bottom: 1.25rem;
            line-height: 1.8;
        }
        .article-content a {
            color: #4f46e5;
            text-decoration: underline;
            text-underline-offset: 3px;
            text-decoration-color: rgba(79, 70, 229, 0.3);
            transition: text-decoration-color 0.2s;
        }
        .article-content a:hover {
            text-decoration-color: #4f46e5;
        }
        .article-content blockquote {
            border-left: 4px solid #6366f1;
            padding: 1rem 1.25rem;
            margin: 1.5rem 0;
            background: linear-gradient(135deg, #eef2ff, #f5f3ff);
            border-radius: 0 0.75rem 0.75rem 0;
            font-style: italic;
            color: #4b5563;
        }
        .article-content pre {
            background: #1e1b4b;
            color: #e0e7ff;
            padding: 1.5rem;
            border-radius: 1rem;
            overflow-x: auto;
            margin: 1.5rem 0;
            font-family: 'JetBrains Mono', 'Fira Code', monospace;
            font-size: 0.875rem;
            line-height: 1.7;
        }
        .article-content :not(pre) > code {
            background: #eef2ff;
            color: #4f46e5;
            padding: 0.2rem 0.5rem;
            border-radius: 0.375rem;
            font-size: 0.875em;
            font-family: 'JetBrains Mono', 'Fira Code', monospace;
        }
        .article-content ul, .article-content ol {
            margin: 1rem 0;
            padding-left: 1.5rem;
        }
        .article-content li {
            margin-bottom: 0.5rem;
            line-height: 1.7;
        }
        .article-content ul li::marker {
            color: #6366f1;
        }
        .article-content ol li::marker {
            color: #6366f1;
            font-weight: 600;
        }
        .article-content img {
            border-radius: 1rem;
            margin: 1.5rem 0;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .article-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
        }
        .article-content th, .article-content td {
            padding: 0.75rem 1rem;
            border: 1px solid #e5e7eb;
            text-align: left;
        }
        .article-content th {
            background: #f9fafb;
            font-weight: 600;
        }
        .article-content hr {
            border: none;
            height: 1px;
            background: linear-gradient(90deg, transparent, #d1d5db, transparent);
            margin: 2rem 0;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-900 antialiased min-h-screen flex flex-col">
    <!-- ===== Navbar ===== -->
    <header x-data="{ scrolled: false, mobileOpen: false }"
            @scroll.window="scrolled = (window.scrollY > 20)"
            :class="scrolled ? 'glass shadow-sm border-b border-gray-100' : 'bg-transparent'"
            class="fixed top-0 left-0 right-0 z-50 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-purple-600 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/>
                    </svg>
                </div>
                <span class="font-bold text-lg tracking-tight"><?= Template::escape($site['name'] ?? 'P2Node') ?></span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden md:flex items-center gap-1">
                <?php foreach ($navModules as $name => $meta): ?>
                <?php  ?>
                <a href="/<?= $name === 'home' ? '' : $name ?>"
                   class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
                          <?= ($currentModule ?? '') === $name
                              ? 'text-brand-600 bg-brand-50'
                              : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' ?>">
                    <?= Template::escape($meta['title'] ?? $name) ?>
                </a>
                <?php endforeach; ?>
            </nav>

            <!-- Mobile Menu Button -->
            <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors">
                <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="mobileOpen" x-cloak class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="md:hidden glass border-t border-gray-100">
            <div class="max-w-6xl mx-auto px-6 py-4 space-y-1">
                <?php foreach ($navModules as $name => $meta): ?>
                <a href="/<?= $name === 'home' ? '' : $name ?>"
                   class="block px-4 py-3 rounded-lg text-sm font-medium transition-colors
                          <?= ($currentModule ?? '') === $name
                              ? 'text-brand-600 bg-brand-50'
                              : 'text-gray-600 hover:bg-gray-100' ?>">
                    <?= Template::escape($meta['title'] ?? $name) ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
    </header>

    <!-- ===== Spacer for fixed nav ===== -->
    <div class="h-16"></div>

    <!-- ===== Main Content ===== -->
    <main class="flex-1">
        <?= $content ?>
    </main>

    <!-- ===== Footer ===== -->
    <footer class="bg-white border-t border-gray-100 mt-24">
        <div class="max-w-6xl mx-auto px-6 py-16">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-10">
                <!-- Brand -->
                <div class="col-span-2 md:col-span-1">
                    <a href="/" class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-brand-500 to-purple-600 flex items-center justify-center">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/>
                            </svg>
                        </div>
                        <span class="font-bold"><?= Template::escape($site['name'] ?? 'P2Node') ?></span>
                    </a>
                    <p class="text-sm text-gray-500 leading-relaxed">
                        <?= Template::escape($site['description'] ?? '个人服务器框架') ?>
                    </p>
                </div>

                <!-- Navigation -->
                <div>
                    <h4 class="font-semibold text-sm text-gray-900 mb-4">导航</h4>
                    <ul class="space-y-3">
                        <?php foreach (array_slice($navModules, 0, 4) as $name => $meta): ?>
                        <li>
                            <a href="/<?= $name === 'home' ? '' : $name ?>"
                               class="text-sm text-gray-500 hover:text-brand-600 transition-colors">
                                <?= Template::escape($meta['title'] ?? $name) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- More -->
                <div>
                    <h4 class="font-semibold text-sm text-gray-900 mb-4">更多</h4>
                    <ul class="space-y-3">
                        <?php foreach (array_slice($navModules, 4, 4) as $name => $meta): ?>
                        <li>
                            <a href="/<?= $name === 'home' ? '' : $name ?>"
                               class="text-sm text-gray-500 hover:text-brand-600 transition-colors">
                                <?= Template::escape($meta['title'] ?? $name) ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- System -->
                <div>
                    <h4 class="font-semibold text-sm text-gray-900 mb-4">系统</h4>
                    <ul class="space-y-3">
                        <li></li>
                        <li><a href="/about" class="text-sm text-gray-500 hover:text-brand-600 transition-colors">关于本站</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="mt-12 pt-8 border-t border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-sm text-gray-400">
                    <?= Template::escape($site['footer'] ?? '© ' . date('Y') . ' P2Node. All rights reserved.') ?>
                </p>
                <p class="text-sm text-gray-400">
                    Powered by <span class="font-semibold text-gray-600">P2Node</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- ===== Back to Top ===== -->
    <button x-data="{ visible: false }"
            @scroll.window="visible = (window.scrollY > 500)"
            x-show="visible"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-4"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            class="fixed bottom-8 right-8 w-12 h-12 rounded-full bg-white shadow-lg border border-gray-200 flex items-center justify-center text-gray-600 hover:text-brand-600 hover:border-brand-200 hover:shadow-xl transition-all z-50">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7"/>
        </svg>
    </button>

    <!-- ===== 联系栏 ===== -->
    <div x-data="contactBar()" class="fixed bottom-8 left-8 z-50">
        <!-- 展开面板 -->
        <div x-show="open" x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-4"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="mb-3 w-80 bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden"
             @click.outside="open = false">
            <!-- 头部 -->
            <div class="bg-gradient-to-r from-brand-500 to-brand-600 px-5 py-3">
                <div class="flex items-center justify-between">
                    <span class="text-white font-semibold text-sm">联系我</span>
                    <button @click="open = false" class="text-white/70 hover:text-white">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- 音视频呼叫按钮 -->
            <div class="px-5 pt-4 pb-2">
                <div class="text-xs text-gray-400 mb-2">实时通话</div>
                <div class="flex gap-2">
                    <button @click="startCall('audio')"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg bg-gray-50 hover:bg-brand-50 border border-gray-200 hover:border-brand-300 text-sm font-medium text-gray-700 hover:text-brand-600 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 15.284 3 6V5z"/></svg>
                        语音
                    </button>
                    <button @click="startCall('video')"
                            class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg bg-gray-50 hover:bg-brand-50 border border-gray-200 hover:border-brand-300 text-sm font-medium text-gray-700 hover:text-brand-600 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                        视频
                    </button>
                </div>
                <div x-show="callStatus || callError" class="mt-2 text-xs text-center" :class="callStatus === 'connecting' ? 'text-yellow-600' : (callStatus === 'active' ? 'text-green-600' : (callError ? 'text-red-600' : 'text-gray-500'))">
                    <span x-text="callError || callStatusText"></span>
                </div>
                <div x-show="callError && needHttps" class="mt-2 p-2 bg-orange-50 text-orange-700 rounded text-xs leading-relaxed">
                    浏览器要求 HTTPS 才能使用通话功能。临时方案:手机 Chrome 地址栏输入 <code>chrome://flags</code>,搜索 "insecure origins",添加 <code>http://localhost:8888</code> 到白名单。
                </div>
                <!-- 通话中:挂断按钮 -->
                <div x-show="callStatus === 'active'" class="mt-2">
                    <button @click="endCall()"
                            class="w-full py-2 bg-red-500 text-white rounded-lg text-sm font-medium hover:bg-red-600 transition-colors">
                        挂断
                    </button>
                </div>
            </div>

            <div class="border-t border-gray-100 mx-5"></div>

            <!-- 留言表单 -->
            <form @submit.prevent="submitMessage()" class="p-5 space-y-3">
                <div class="text-xs text-gray-400">留言</div>
                <div x-show="msgSuccess" class="p-3 bg-green-50 text-green-700 rounded-lg text-sm">留言已收到，会尽快回复</div>
                <div x-show="msgError" class="p-3 bg-red-50 text-red-700 rounded-lg text-sm" x-text="msgError"></div>
                <!-- 蜜罐字段:对真实用户隐藏,机器人会自动填充,后端命中即丢弃 -->
                <input type="text" name="website" x-model="msgHp" tabindex="-1" autocomplete="off"
                       class="absolute -left-[9999px] w-px h-px overflow-hidden" aria-hidden="true">
                <div>
                    <input x-model="msgName" type="text" placeholder="昵称 *" required maxlength="50"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-brand-400">
                </div>
                <div>
                    <input x-model="msgEmail" type="email" placeholder="邮箱（选填）"
                           class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-brand-400">
                </div>
                <div>
                    <textarea x-model="msgContent" placeholder="留言内容 *" required maxlength="2000" rows="3"
                              class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-brand-400 resize-none"></textarea>
                </div>
                <button type="submit" :disabled="msgSubmitting"
                        class="w-full py-2 bg-brand-500 text-white rounded-lg text-sm font-medium hover:bg-brand-600 transition-colors disabled:opacity-50">
                    <span x-show="!msgSubmitting">发送留言</span>
                    <span x-show="msgSubmitting">发送中...</span>
                </button>
            </form>
        </div>

        <!-- 触发按钮 -->
        <button @click="open = !open"
                aria-label="联系我:留言或实时通话"
                class="w-14 h-14 rounded-full bg-gradient-to-br from-brand-500 to-brand-600 text-white shadow-lg hover:shadow-xl hover:scale-105 transition-all flex items-center justify-center">
            <svg x-show="!open" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <svg x-show="open" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- ===== 视频通话容器 ===== -->
    <div x-show="callStatus === 'active' && callType === 'video'" x-cloak
         style="position:fixed;inset:0;z-index:9999;background:#000;display:none;">
        <!-- 远程视频(对方的) -->
        <video id="remote-video" autoplay playsinline
               style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;"></video>
        <!-- 本地视频(自己的,画中画) -->
        <video id="local-video" autoplay playsinline muted
               style="position:absolute;top:16px;right:16px;width:120px;height:160px;object-fit:cover;border-radius:8px;border:2px solid rgba(255,255,255,0.3);background:#222;"></video>
        <!-- 顶部信息栏 -->
        <div style="position:absolute;top:0;left:0;right:0;padding:16px 20px;background:linear-gradient(to bottom,rgba(0,0,0,0.6),transparent);display:flex;justify-content:space-between;align-items:center;">
            <span style="color:white;font-size:14px;font-weight:500;" x-text="callStatusText"></span>
        </div>
        <!-- 挂断按钮 -->
        <button @click="endCall()"
                style="position:absolute;bottom:32px;left:50%;transform:translateX(-50%);padding:12px 32px;background:#ef4444;color:white;border:none;border-radius:24px;font-size:14px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            挂断
        </button>
    </div>

    <!-- ===== AOS Init ===== -->
    <script src="/static/aos.js"></script>
    <script src="/modules/_core/realtime/static/signal.js"></script>
    <script>
        function contactBar() {
            return {
                open: false,
                callStatus: '',
                callStatusText: '',
                callError: '',
                needHttps: false,
                callType: 'audio',
                msgName: '',
                msgEmail: '',
                msgContent: '',
                msgSubmitting: false,
                msgSuccess: false,
                msgError: '',
                signal: null,
                callTimeout: null,

                init() {
                    if (typeof P2NodeSignal === 'undefined') {
                        console.error('[前台] signal.js 未加载,联系功能不可用');
                        return;
                    }
                    this.signal = new P2NodeSignal();
                    this.signal.onCallRejected = () => {
                        this.callStatus = '';
                        this.callError = '对方未接听';
                        this._clearTimers();
                        setTimeout(() => { this.callError = ''; this.needHttps = false; }, 5000);
                    };
                    this.signal.onCallEnded = () => {
                        this.callStatus = '';
                        this.callError = '通话已结束';
                        this._clearTimers();
                        setTimeout(() => { this.callError = ''; this.needHttps = false; }, 3000);
                    };
                    this.signal.onCallAccepted = () => {
                        if (this.callTimeout) {
                            clearTimeout(this.callTimeout);
                            this.callTimeout = null;
                        }
                        this.callStatus = 'active';
                        this.callError = '';
                        this.needHttps = false;
                        // 视频通话:绑定本地/远程流
                        this._bindVideoStreams();
                    };
                    this.signal.onCallFailed = (data) => {
                        this.callStatus = '';
                        this.callError = data.reason || '通话失败';
                        this.needHttps = !!data.needHttps;
                        this._clearTimers();
                        // HTTPS 错误不自动消失(让用户看完提示)
                        if (!this.needHttps) {
                            setTimeout(() => { this.callError = ''; this.needHttps = false; }, 8000);
                        }
                    };
                },

                _bindVideoStreams() {
                    if (this.callType !== 'video') return;
                    // 本地视频
                    const localVideo = document.getElementById('local-video');
                    if (localVideo && this.signal.localStream) {
                        localVideo.srcObject = this.signal.localStream;
                    }
                    // 远程视频:onRemoteStream 回调
                    this.signal.onRemoteStream = (stream) => {
                        const remoteVideo = document.getElementById('remote-video');
                        if (remoteVideo) {
                            remoteVideo.srcObject = stream;
                        }
                    };
                    // 如果远程流已存在(回调注册晚)
                    if (this.signal.remoteStream) {
                        const remoteVideo = document.getElementById('remote-video');
                        if (remoteVideo) remoteVideo.srcObject = this.signal.remoteStream;
                    }
                },

                _clearTimers() {
                    if (this.callTimeout) { clearTimeout(this.callTimeout); this.callTimeout = null; }
                },

                async startCall(type) {
                    if (this.callStatus) return; // 防止重复点击
                    console.log('[前台] 发起通话:', type, '昵称:', this.msgName);
                    this.callType = type;
                    this.callStatus = 'connecting';
                    this.callStatusText = '正在连接...';
                    this.callError = '';
                    this.needHttps = false;
                    try {
                        const name = this.msgName || '匿名访客';
                        await this.signal.registerVisitor(name);
                        console.log('[前台] visitor 注册成功,发送 call_request');
                        this.signal.requestCall(type, name);
                        this.callStatusText = '正在等待接听...';
                        // 30 秒无人接听则自动关闭
                        this.callTimeout = setTimeout(() => {
                            this.callStatus = '';
                            this.callError = '无人接听';
                            this.signal.disconnect();
                            setTimeout(() => { this.callError = ''; this.needHttps = false; }, 3000);
                        }, 30000);
                    } catch (e) {
                        console.error('[前台] 通话发起失败:', e);
                        this.callStatus = '';
                        this.callError = '连接失败,请确认信令服务已启动';
                        this._clearTimers();
                        setTimeout(() => { this.callError = ''; this.needHttps = false; }, 3000);
                    }
                },

                endCall() {
                    if (this.signal) {
                        this.signal.endCall();
                        this.signal.disconnect();
                    }
                    // 清理视频流
                    const localVideo = document.getElementById('local-video');
                    const remoteVideo = document.getElementById('remote-video');
                    if (localVideo) localVideo.srcObject = null;
                    if (remoteVideo) remoteVideo.srcObject = null;
                    this.callStatus = '';
                    this.callError = '通话已结束';
                    this._clearTimers();
                    setTimeout(() => { this.callError = ''; this.needHttps = false; }, 3000);
                },

                async submitMessage() {
                    if (!this.msgName || !this.msgContent) return;
                    this.msgSubmitting = true;
                    this.msgError = '';
                    try {
                        const res = await fetch('/api/messages', {
                            method: 'POST',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({name: this.msgName, email: this.msgEmail, content: this.msgContent, website: this.msgHp || ''}),
                        });
                        const data = await res.json();
                        if (data.success) {
                            this.msgSuccess = true;
                            this.msgName = '';
                            this.msgEmail = '';
                            this.msgContent = '';
                            setTimeout(() => this.msgSuccess = false, 3000);
                        } else {
                            this.msgError = data.error || '提交失败';
                        }
                    } catch (e) {
                        this.msgError = '提交失败，请重试';
                    } finally {
                        this.msgSubmitting = false;
                    }
                },
            };
        }
    </script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 80,
            delay: 100
        });
    </script>
    <!-- 图标渲染器:data-lucide 图标统一替换为内联 SVG -->
    <script src="/themes/default/assets/icons.js"></script>
    <!-- PWA 注册:HTTPS 环境下生效,站点即成为手机上的 app;局域网 http 下静默跳过 -->
    <script>
        if ('serviceWorker' in navigator && location.protocol === 'https:') {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        }
    </script>
</body>

</html>
