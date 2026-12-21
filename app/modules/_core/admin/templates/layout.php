<!DOCTYPE html>
<html lang="zh-CN">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Ccircle cx='16' cy='16' r='15' fill='%236366f1'/%3E%3Ctext x='16' y='21' text-anchor='middle' font-family='Georgia,serif' font-size='13' font-weight='bold' fill='white'%3EP%3C/text%3E%3C/svg%3E">
    <title><?= Template::escape($title ?? '') ?> - 后台管理</title>
    <link rel="stylesheet" href="/static/fonts.css">
    <?php
    // 后台样式跟随当前主题:优先加载主题专属 admin.css,无则回退 default
    $_adminTheme = $theme['name'] ?? 'default';
    if (!file_exists(APP_DIR . "/themes/{$_adminTheme}/assets/admin.css")) {
        $_adminTheme = 'default';
    }
    ?>
    <link rel="stylesheet" href="/themes/<?= Template::escape($_adminTheme) ?>/assets/admin.css">
    <script src="/themes/default/assets/icons.js"></script>
    <script defer src="/static/alpine.min.js"></script>
    <script src="/modules/_core/realtime/static/signal.js"></script>
    <?php if (($theme['primary_color'] ?? '') !== '#6366f1'): ?>
        <style>
            :root {
                --primary: <?= Template::escape($theme['primary_color'] ?? '#6366f1') ?>;
            }
        </style>
    <?php endif; ?>
</head>

<body>
    <div class="sidebar">
        <h2>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
            </svg>
            <?= Template::escape($site['name'] ?? 'P2Node') ?>
        </h2>
        <nav>
            <a href="/admin" <?= ($title ?? '') === '后台管理' ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" />
                    <rect x="14" y="3" width="7" height="7" />
                    <rect x="14" y="14" width="7" height="7" />
                    <rect x="3" y="14" width="7" height="7" />
                </svg> 仪表盘
            </a>
            <div class="nav-section">内容管理</div>
            <a href="/admin/blog" <?= strpos($title ?? '', '文章') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 20h9" />
                    <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                </svg> 文章
            </a>
            <a href="/admin/knowledge" <?= strpos($title ?? '', '知识库') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z" />
                </svg> 知识库
            </a>
            <a href="/admin/portfolio" <?= strpos($title ?? '', '作品') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                    <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                </svg> 作品集
            </a>
            <a href="/admin/links" <?= strpos($title ?? '', '链接') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                </svg> 链接
            </a>
            <a href="/admin/timeline" <?= strpos($title ?? '', '时间') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10" />
                    <polyline points="12 6 12 12 16 14" />
                </svg> 时间线
            </a>
            <div class="nav-section">页面与资源</div>
            <a href="/admin/resume" <?= strpos($title ?? '', '简历') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                    <line x1="16" y1="13" x2="8" y2="13" />
                    <line x1="16" y1="17" x2="8" y2="17" />
                    <polyline points="10 9 9 9 8 9" />
                </svg> 简历
            </a>
            <a href="/admin/gallery" <?= strpos($title ?? '', '相册') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <polyline points="21 15 16 10 5 21" />
                </svg> 相册
            </a>
            <a href="/admin/files" <?= strpos($title ?? '', '文件') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" />
                </svg> 文件
            </a>
            <a href="/admin/pages" <?= ($title ?? '') === '页面管理' ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z" />
                    <polyline points="13 2 13 9 20 9" />
                </svg> 页面
            </a>
            <div class="nav-section">系统</div>
            <a href="/admin/security" <?= ($title ?? '') === '安全巡检' ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="M9 12l2 2 4-4" />
                </svg> 安全巡检
            </a>
            <a href="/admin/messages" <?= strpos($title ?? '', '留言') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                </svg> 留言管理
            </a>
            <a href="/admin/call-logs" <?= strpos($title ?? '', '通话') !== false ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                </svg> 通话记录
            </a>
            <a href="/admin/settings" <?= ($title ?? '') === '站点设置' ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                </svg> 站点设置
            </a>
            <a href="/admin/modules" <?= ($title ?? '') === '模块管理' ? 'class="active"' : '' ?>>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20.91 8.84 14.8 2.72a2.8 2.8 0 0 0-3.79 0L3.1 10.62a2.8 2.8 0 0 0 0 3.79l6.12 6.12a2.8 2.8 0 0 0 3.79 0l7.9-7.9a2.8 2.8 0 0 0 0-3.79z" />
                </svg> 模块管理
            </a>
        </nav>
        <div class="bottom">
            <a href="/" target="_blank"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                    <polyline points="15 3 21 3 21 9" />
                    <line x1="10" y1="14" x2="21" y2="3" />
                </svg> 查看站点</a>
            <a href="/admin/logout"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                    <polyline points="16 17 21 12 16 7" />
                    <line x1="21" y1="12" x2="9" y2="12" />
                </svg> 退出登录</a>
        </div>
    </div>

    <div class="main">
        <?php $flash = Session::getFlash('success');
        if ($flash): ?>
            <div class="alert alert-success"><i data-lucide="check-circle"></i> <?= Template::escape($flash) ?></div>
        <?php endif; ?>
        <?php $flashError = Session::getFlash('error');
        if ($flashError): ?>
            <div class="alert alert-error"><i data-lucide="alert-circle"></i> <?= Template::escape($flashError) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </div>

    <?php if (Auth::check()): ?>
    <!-- 来电通知 -->
    <div x-data="callNotification()" x-init="init()" x-show="show" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-200" style="position:fixed;bottom:24px;right:24px;z-index:999;width:320px;background:white;border-radius:16px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);border:1px solid #e5e7eb;overflow:hidden;font-family:'Noto Sans SC',sans-serif;">
        <div style="background:linear-gradient(135deg,#10b981,#059669);padding:12px 20px;display:flex;align-items:center;justify-content:space-between;">
            <span style="color:white;font-weight:600;font-size:14px;"><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:white;margin-right:8px;"></span>来电</span>
            <span style="color:rgba(255,255,255,0.7);font-size:12px;" x-text="callType === 'video' ? '视频通话' : '语音通话'"></span>
        </div>
        <div style="padding:20px;text-align:center;">
            <div style="font-weight:600;color:#111827;margin-bottom:4px;" x-text="visitorName"></div>
            <div style="font-size:13px;color:#6b7280;margin-bottom:16px;" x-text="callType === 'video' ? '请求视频通话' : '请求语音通话'"></div>
            <div style="display:flex;gap:12px;">
                <button @click="rejectCall()" style="flex:1;padding:10px;border-radius:8px;background:#f3f4f6;color:#374151;font-size:13px;font-weight:500;border:none;cursor:pointer;">拒绝</button>
                <button @click="acceptCall()" style="flex:1;padding:10px;border-radius:8px;background:#10b981;color:white;font-size:13px;font-weight:500;border:none;cursor:pointer;">接听</button>
            </div>
        </div>
    </div>
    <!-- 通话中(语音) -->
    <div x-data="activeCall()" x-init="init()" x-show="active && callType !== 'video'" style="position:fixed;bottom:24px;right:24px;z-index:999;width:320px;background:white;border-radius:16px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);border:1px solid #e5e7eb;overflow:hidden;font-family:'Noto Sans SC',sans-serif;">
        <div style="background:linear-gradient(135deg,#6366f1,#4f46e5);padding:12px 20px;display:flex;align-items:center;justify-content:space-between;">
            <span style="color:white;font-weight:600;font-size:14px;"><span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:#4ade80;margin-right:8px;"></span>通话中</span>
            <span style="color:rgba(255,255,255,0.7);font-size:12px;" x-text="elapsed"></span>
        </div>
        <div style="padding:20px;text-align:center;">
            <div style="font-weight:600;color:#111827;margin-bottom:8px;" x-text="visitorName"></div>
            <button @click="endCall()" style="width:100%;padding:10px;border-radius:8px;background:#ef4444;color:white;font-size:13px;font-weight:500;border:none;cursor:pointer;">挂断</button>
        </div>
    </div>
    <!-- 通话中(视频) -->
    <div x-data="activeCall()" x-show="active && callType === 'video'" x-cloak style="position:fixed;inset:0;z-index:9999;background:#000;display:none;">
        <video id="admin-remote-video" autoplay playsinline style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;"></video>
        <video id="admin-local-video" autoplay playsinline muted style="position:absolute;top:16px;right:16px;width:120px;height:160px;object-fit:cover;border-radius:8px;border:2px solid rgba(255,255,255,0.3);background:#222;"></video>
        <div style="position:absolute;top:0;left:0;right:0;padding:16px 20px;background:linear-gradient(to bottom,rgba(0,0,0,0.6),transparent);display:flex;justify-content:space-between;align-items:center;">
            <span style="color:white;font-size:14px;font-weight:500;" x-text="visitorName + ' · ' + elapsed"></span>
        </div>
        <button @click="endCall()" style="position:absolute;bottom:32px;left:50%;transform:translateX(-50%);padding:12px 32px;background:#ef4444;color:white;border:none;border-radius:24px;font-size:14px;font-weight:500;cursor:pointer;display:flex;align-items:center;gap:8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            挂断
        </button>
    </div>

    <script>
        // 后台来电通知:基于 WebSocket(端口 8090),无 PHP 阻塞
        // 启动即连接信令服务,持续监听来电
        // 通话期间通过 WebSocket 实时收发信令,挂断时清理
        function callNotification() {
            return {
                show: false, callId: '', callType: '', visitorName: '',
                signal: null,

                async init() {
                    if (typeof P2NodeSignal === 'undefined') {
                        console.error('[后台] signal.js 未加载,来电通知不可用');
                        return;
                    }
                    // 用 promise 缓存防止 async 竞态(Alpine.js 可能触发多次 init)
                    if (!window.__adminCallSignalPromise) {
                        console.log('[后台] 创建信令连接...');
                        const signal = new P2NodeSignal();
                        window.__adminCallSignalPromise = signal.registerOwner().then(() => {
                            console.log('[后台] owner 注册成功,等待来电');
                            return signal;
                        }).catch(e => {
                            window.__adminCallSignalPromise = null;
                            console.error('[后台] 信令服务连接失败,通话功能不可用。请确认 server/signal-server.js 已启动(端口 8090)', e);
                            throw e;
                        });
                    }
                    try {
                        this.signal = await window.__adminCallSignalPromise;
                        this._bindCallbacks();
                    } catch (e) {
                        // 连接失败,保持 signal = null
                    }
                },

                _bindCallbacks() {
                    // 用 window 事件分发,避免多个 Alpine 实例回调互相覆盖
                    // signal 回调只绑定一次,转发为 window 事件
                    if (!window.__adminCallDispatchBound) {
                        window.__adminCallDispatchBound = true;
                        this.signal.onCallIncoming = (data) => {
                            console.log('[后台] 收到来电:', JSON.stringify(data));
                            window.dispatchEvent(new CustomEvent('admin-call-incoming', { detail: data }));
                        };
                        this.signal.onCallEnded = (data) => {
                            console.log('[后台] 通话结束:', data);
                            window.dispatchEvent(new CustomEvent('admin-call-ended', { detail: data }));
                            window.dispatchEvent(new CustomEvent('call-ended'));
                        };
                        this.signal.onReplaced = () => {
                            console.warn('[后台] 被另一个后台会话替换,本页通话功能已停用');
                            window.__adminCallSignalPromise = null;
                            window.__adminCallDispatchBound = false;
                            window.dispatchEvent(new CustomEvent('admin-call-replaced'));
                        };
                    }
                    // 当前实例监听 window 事件
                    if (!this._callListenersBound) {
                        this._callListenersBound = true;
                        window.addEventListener('admin-call-incoming', (e) => {
                            const data = e.detail;
                            if (this.show) return;
                            this.callId = data.call_id;
                            this.callType = data.call_type;
                            this.visitorName = data.visitor_name || '匿名访客';
                            this.show = true;
                        });
                        window.addEventListener('admin-call-ended', () => {
                            this.show = false;
                        });
                        window.addEventListener('admin-call-replaced', () => {
                            this.signal = null;
                            this.show = false;
                        });
                        // activeCall 的挂断按钮通过这个事件触发 signal.endCall
                        window.addEventListener('admin-end-call', () => {
                            if (this.signal && this.callId) {
                                console.log('[后台] 站主主动挂断:', this.callId);
                                this.signal.endCall();
                                this.callId = '';
                                this.show = false;
                            }
                        });
                    }
                },

                async acceptCall() {
                    if (!this.signal) return;
                    try {
                        await this.signal.acceptCall(this.callId);
                        await this.signal.setupAsCaller(this.callType);
                        this.show = false;
                        window.dispatchEvent(new CustomEvent('call-accepted', {
                            detail: { callId: this.callId, callType: this.callType, visitorName: this.visitorName }
                        }));
                    } catch (e) {
                        console.error('[后台] 接听失败:', e);
                        alert('接听失败: ' + (e.message || '未知错误'));
                        this.show = false;
                    }
                },

                rejectCall() {
                    if (this.signal) this.signal.rejectCall(this.callId);
                    this.show = false;
                },
            };
        }
        function activeCall() {
            return {
                active: false, callId: '', callType: '', visitorName: '', elapsed: '00:00', timer: null, seconds: 0,

                init() {
                    window.addEventListener('call-accepted', (e) => {
                        this.active = true;
                        this.callId = e.detail.callId;
                        this.callType = e.detail.callType;
                        this.visitorName = e.detail.visitorName;
                        this.seconds = 0;
                        this.timer = setInterval(() => {
                            this.seconds++;
                            const m = String(Math.floor(this.seconds / 60)).padStart(2, '0');
                            const s = String(this.seconds % 60).padStart(2, '0');
                            this.elapsed = m + ':' + s;
                        }, 1000);
                        // 视频通话:绑定本地/远程流
                        if (this.callType === 'video') {
                            this._bindVideoStreams();
                        }
                    });
                    window.addEventListener('call-ended', () => { this.endCall(); });
                },

                _bindVideoStreams() {
                    // 本地视频(signal 的 localStream 在 setupAsCaller 后就有)
                    const localVideo = document.getElementById('admin-local-video');
                    if (window.__adminCallSignalPromise) {
                        window.__adminCallSignalPromise.then(signal => {
                            if (localVideo && signal.localStream) {
                                localVideo.srcObject = signal.localStream;
                            }
                            // 远程视频流回调
                            signal.onRemoteStream = (stream) => {
                                const remoteVideo = document.getElementById('admin-remote-video');
                                if (remoteVideo) remoteVideo.srcObject = stream;
                            };
                            // 如果远程流已存在
                            if (signal.remoteStream) {
                                const remoteVideo = document.getElementById('admin-remote-video');
                                if (remoteVideo) remoteVideo.srcObject = signal.remoteStream;
                            }
                        });
                    }
                },

                endCall() {
                    if (!this.active) return;
                    this.active = false;
                    clearInterval(this.timer);
                    // 清理视频流
                    const localVideo = document.getElementById('admin-local-video');
                    const remoteVideo = document.getElementById('admin-remote-video');
                    if (localVideo) localVideo.srcObject = null;
                    if (remoteVideo) remoteVideo.srcObject = null;
                    // 通过 window 事件让 callNotification 调用 signal.endCall
                    window.dispatchEvent(new CustomEvent('admin-end-call'));
                },
            };
        }
    </script>
    <?php endif; ?>

</body>

</html>
