<?php
// Server-side data for initial render
$results = is_array($data) ? ($data['results'] ?? []) : [];
$cacheTime = is_array($data) ? ($data['cache_time'] ?? '') : '';
$error = $error ?? '';
$pc = Template::escape($theme['primary_color'] ?? '#6366f1');
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>热榜日报 | The Daily Hot</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Serif+SC:wght@400;600;700;900&family=Playfair+Display:wght@400;700;900&family=Source+Serif+4:ital,wght@0,400;0,600;0,800;1,400&display=swap" rel="stylesheet">
    <style>
    :root {
        --paper-bg: #faf9f7;
        --paper-dark: #1a1814;
        --ink-color: #3d3a36;
        --ink-light: #6b6660;
        --ink-muted: #9a958f;
        --accent-primary: #c45c4a;
        --accent-secondary: #8b7355;
        --divider-color: rgba(0, 0, 0, 0.08);
        --shadow-light: 0 2px 8px rgba(0, 0, 0, 0.04);
        --shadow-medium: 0 4px 20px rgba(0, 0, 0, 0.06);
        --shadow-heavy: 0 8px 40px rgba(0, 0, 0, 0.08);
        --font-serif: 'Noto Serif SC', 'Source Serif 4', Georgia, serif;
        --font-display: 'Playfair Display', 'Noto Serif SC', serif;
        --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --bg-gradient-start: #f5f3f0;
        --bg-gradient-end: #ebe8e4;
        font-size: 14px;
    }
    [data-font-size="medium"] { font-size: 20px; }
    [data-font-size="large"] { font-size: 24px; }
    [data-theme="mint"] {
        --paper-bg: #f6faf7; --ink-color: #2d4a3e; --ink-light: #5a7a6a; --ink-muted: #8aa89a;
        --accent-primary: #4a9a7a; --accent-secondary: #6b8a7a; --divider-color: rgba(45, 74, 62, 0.1);
        --bg-gradient-start: #eef5f0; --bg-gradient-end: #e0ebe4;
    }
    [data-theme="sky"] {
        --paper-bg: #f7f9fc; --ink-color: #2c3e50; --ink-light: #5a7a9a; --ink-muted: #8aa0b5;
        --accent-primary: #4a8ac4; --accent-secondary: #6a8ab0; --divider-color: rgba(44, 62, 80, 0.1);
        --bg-gradient-start: #eef3fa; --bg-gradient-end: #e0e8f4;
    }
    [data-theme="sakura"] {
        --paper-bg: #fdf9fa; --ink-color: #4a3a3e; --ink-light: #7a6a6e; --ink-muted: #a89a9e;
        --accent-primary: #d48a9a; --accent-secondary: #b08a8e; --divider-color: rgba(74, 58, 62, 0.1);
        --bg-gradient-start: #faf0f2; --bg-gradient-end: #f4e8ea;
    }
    [data-theme="lavender"] {
        --paper-bg: #f8f7fa; --ink-color: #3a3a4e; --ink-light: #6a6a8a; --ink-muted: #9a9ab5;
        --accent-primary: #8a7ab5; --accent-secondary: #9a8aa8; --divider-color: rgba(58, 58, 78, 0.1);
        --bg-gradient-start: #f2f0fa; --bg-gradient-end: #e8e4f4;
    }
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body {
        font-family: var(--font-serif);
        background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
        color: var(--ink-color);
        line-height: 1.7;
        min-height: 100vh;
        overflow-x: hidden;
    }
    .paper-texture {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        pointer-events: none; opacity: 0.02; z-index: 1000;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)'/%3E%3C/svg%3E");
    }
    .newspaper-wrapper {
        max-width: 1200px; margin: 0 auto; background: var(--paper-bg);
        box-shadow: var(--shadow-heavy); min-height: 100vh; position: relative;
    }
    .masthead {
        background: linear-gradient(180deg, var(--paper-bg) 0%, rgba(0, 0, 0, 0.01) 100%);
        border-bottom: 3px double var(--ink-color); padding: 1.2rem 2rem; text-align: center;
    }
    .masthead-top {
        display: flex; justify-content: space-between; align-items: center;
        font-size: 0.85rem; color: var(--ink-light); margin-bottom: 0.8rem;
        padding-bottom: 0.5rem; border-bottom: 1px solid var(--divider-color);
    }
    .edition-label { font-weight: 600; color: var(--accent-primary); letter-spacing: 0.05em; }
    .masthead-center { display: flex; align-items: center; gap: 0.5rem; }
    .separator { color: var(--ink-muted); }
    .masthead-right { font-variant-numeric: oldstyle-nums; }
    .masthead-title { display: flex; align-items: center; justify-content: center; gap: 1.5rem; margin: 1rem 0; }
    .title-decoration { color: var(--accent-secondary); font-size: 1.2rem; }
    .main-title { display: flex; flex-direction: column; align-items: center; }
    .title-cn {
        font-family: var(--font-display); font-size: 2.8rem; font-weight: 900;
        letter-spacing: 0.15em; color: var(--ink-color); text-shadow: 1px 1px 0 rgba(0, 0, 0, 0.05);
    }
    .title-en {
        font-family: var(--font-display); font-size: 0.9rem; font-weight: 400;
        letter-spacing: 0.4em; color: var(--ink-light); margin-top: 0.3rem;
    }
    .slogan { font-style: italic; color: var(--ink-muted); font-size: 0.9rem; margin-top: 0.5rem; }
    .page-nav {
        display: flex; justify-content: center; gap: 0.5rem; padding: 1rem 2rem;
        background: rgba(0, 0, 0, 0.01); border-bottom: 1px solid var(--divider-color); flex-wrap: wrap;
    }
    .page-btn {
        display: flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem;
        background: transparent; border: 1px solid var(--divider-color); border-radius: 4px;
        font-family: var(--font-serif); font-size: 0.9rem; color: var(--ink-light);
        cursor: pointer; transition: var(--transition-smooth);
    }
    .page-btn:hover { background: rgba(0, 0, 0, 0.02); border-color: var(--ink-muted); }
    .page-btn.active { background: var(--ink-color); color: var(--paper-bg); border-color: var(--ink-color); }
    .page-btn .icon { width: 18px; height: 18px; }
    .action-bar {
        display: flex; align-items: center; justify-content: center; gap: 1.5rem;
        padding: 0.8rem 2rem; border-bottom: 1px solid var(--divider-color); background: rgba(0, 0, 0, 0.005);
    }
    .btn-extra {
        display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem;
        background: transparent; border: 1px solid var(--divider-color); border-radius: 4px;
        font-family: var(--font-serif); font-size: 0.85rem; color: var(--ink-light);
        cursor: pointer; transition: var(--transition-smooth);
    }
    .btn-extra:hover { background: var(--accent-primary); color: white; border-color: var(--accent-primary); }
    .btn-extra .icon { width: 16px; height: 16px; }
    .update-info { display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: var(--ink-muted); }
    .update-label { font-size: 0.75rem; }
    .theme-selector { display: flex; align-items: center; gap: 0.5rem; }
    .theme-label { font-size: 0.8rem; color: var(--ink-muted); }
    .theme-options { display: flex; gap: 0.4rem; }
    .theme-btn {
        width: 24px; height: 24px; border-radius: 50%; border: 2px solid var(--divider-color);
        cursor: pointer; transition: var(--transition-smooth); position: relative;
    }
    .theme-btn:hover { transform: scale(1.15); }
    .theme-btn.active { border-color: var(--ink-color); box-shadow: 0 0 0 2px var(--paper-bg), 0 0 0 4px var(--ink-color); }
    .theme-btn[data-theme="default"] { background: linear-gradient(135deg, #f5f3f0 0%, #c45c4a 100%); }
    .theme-btn[data-theme="mint"] { background: linear-gradient(135deg, #eef5f0 0%, #4a9a7a 100%); }
    .theme-btn[data-theme="sky"] { background: linear-gradient(135deg, #eef3fa 0%, #4a8ac4 100%); }
    .theme-btn[data-theme="sakura"] { background: linear-gradient(135deg, #faf0f2 0%, #d48a9a 100%); }
    .theme-btn[data-theme="lavender"] { background: linear-gradient(135deg, #f2f0fa 0%, #8a7ab5 100%); }
    .font-size-selector { display: flex; align-items: center; gap: 0.5rem; margin-left: 1rem; }
    .font-size-label { font-size: 0.8rem; color: var(--ink-muted); }
    .font-size-options { display: flex; gap: 0.3rem; }
    .font-size-btn {
        padding: 0.2rem 0.6rem; font-size: 0.75rem; border: 1px solid var(--divider-color);
        background: transparent; color: var(--ink-muted); cursor: pointer;
        transition: var(--transition-smooth); border-radius: 3px;
    }
    .font-size-btn:hover { border-color: var(--ink-light); color: var(--ink-color); }
    .font-size-btn.active { background: var(--ink-color); color: var(--paper-bg); border-color: var(--ink-color); }
    .loading-overlay {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        z-index: 2000; overflow: hidden; display: none;
    }
    .loading-overlay.show { display: block; }
    .brush-container { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
    .brush {
        position: absolute; top: -60px; left: 0; width: 100%; height: 60px;
        background: linear-gradient(180deg, transparent 0%, rgba(139, 90, 43, 0.3) 20%, rgba(139, 90, 43, 0.8) 50%, rgba(139, 90, 43, 0.3) 80%, transparent 100%);
        z-index: 3; transition: top 0.1s linear;
    }
    .brush::before {
        content: ''; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
        width: 80px; height: 30px;
        background: linear-gradient(135deg, #8B5A2B 0%, #A0522D 50%, #8B4513 100%);
        border-radius: 4px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3), inset 0 1px 0 rgba(255, 255, 255, 0.2);
    }
    .brush::after {
        content: ''; position: absolute; top: 50%; left: calc(50% + 40px); transform: translateY(-50%);
        width: 60px; height: 8px; background: linear-gradient(90deg, #654321, #8B4513);
        border-radius: 0 4px 4px 0; box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
    }
    .brush-trail {
        position: absolute; top: 0; left: 0; width: 100%; height: 100%;
        background: rgba(250, 249, 247, 0.98); z-index: 2; transition: clip-path 0.1s linear; clip-path: inset(0 0 0 0);
    }
    .pages-container { overflow: hidden; position: relative; }
    .pages-wrapper { display: flex; transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
    .page { min-width: 100%; padding: 2rem; opacity: 0; transform: scale(0.98); transition: opacity 0.4s ease, transform 0.4s ease; }
    .page.active { opacity: 1; transform: scale(1); }
    .page-header { text-align: center; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 2px solid var(--ink-color); }
    .page-title {
        font-family: var(--font-display); font-size: 1.8rem; font-weight: 700;
        color: var(--ink-color); display: flex; align-items: center; justify-content: center; gap: 1rem;
    }
    .title-ornament { color: var(--accent-secondary); font-size: 0.8rem; }
    .page-subtitle { font-size: 0.9rem; color: var(--ink-muted); font-style: italic; margin-top: 0.5rem; }
    .headline-grid, .section-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
    .headline-card, .section-card {
        background: rgba(0, 0, 0, 0.015); border: 1px solid var(--divider-color);
        padding: 1.2rem; transition: var(--transition-smooth); height: 400px; display: flex; flex-direction: column;
    }
    .headline-card .card-content, .section-card .card-content { flex: 1; overflow-y: auto; padding-right: 0.5rem; }
    .headline-card .card-content::-webkit-scrollbar, .section-card .card-content::-webkit-scrollbar { width: 4px; }
    .headline-card .card-content::-webkit-scrollbar-thumb, .section-card .card-content::-webkit-scrollbar-thumb { background: var(--divider-color); border-radius: 2px; }
    .headline-card:hover { box-shadow: var(--shadow-light); transform: translateY(-2px); }
    .headline-card .card-header { display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px dashed var(--divider-color); }
    .headline-card .icon-sm { width: 16px; height: 16px; color: var(--accent-primary); }
    .headline-card .platform-name { font-weight: 600; font-size: 0.9rem; color: var(--ink-color); }
    .headline-card .article-item { padding: 0.6rem 0; border-bottom: 1px dotted var(--divider-color); display: flex; gap: 0.8rem; align-items: flex-start; }
    .headline-card .article-item:last-child { border-bottom: none; }
    .headline-card .rank { font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; color: var(--accent-primary); min-width: 24px; }
    .headline-card .article-title { font-size: 0.9rem; color: var(--ink-color); text-decoration: none; line-height: 1.5; flex: 1; }
    .headline-card .article-title:hover { color: var(--accent-primary); text-decoration: underline; }
    .headline-card .hot-value { font-size: 0.75rem; color: var(--ink-muted); white-space: nowrap; }
    .article-item { padding: 0.7rem 0; border-bottom: 1px dashed var(--divider-color); display: flex; gap: 0.8rem; align-items: flex-start; transition: var(--transition-smooth); }
    .article-item:hover { background: rgba(0, 0, 0, 0.015); padding-left: 0.5rem; }
    .article-item:last-child { border-bottom: none; }
    .rank { font-family: var(--font-display); font-size: 1rem; font-weight: 700; color: var(--accent-primary); min-width: 20px; text-align: center; }
    .article-title { font-size: 0.85rem; color: var(--ink-color); text-decoration: none; line-height: 1.5; flex: 1; }
    .article-title:hover { color: var(--accent-primary); }
    .hot-value { font-size: 0.7rem; color: var(--ink-muted); white-space: nowrap; font-variant-numeric: oldstyle-nums; }
    .page-controls {
        display: flex; align-items: center; justify-content: center; gap: 1.5rem;
        padding: 1.5rem 2rem; border-top: 1px solid var(--divider-color);
        border-bottom: 3px double var(--ink-color); background: rgba(0, 0, 0, 0.01);
    }
    .page-arrow {
        width: 44px; height: 44px; display: flex; align-items: center; justify-content: center;
        background: var(--paper-bg); border: 2px solid var(--ink-color); border-radius: 50%;
        cursor: pointer; transition: var(--transition-smooth);
    }
    .page-arrow:hover:not(:disabled) { background: var(--ink-color); color: var(--paper-bg); }
    .page-arrow:disabled { opacity: 0.3; cursor: not-allowed; }
    .page-arrow svg { width: 20px; height: 20px; }
    .page-indicator { font-family: var(--font-display); font-size: 1.2rem; color: var(--ink-color); display: flex; align-items: center; gap: 0.3rem; }
    .page-indicator .separator { margin: 0 0.3rem; }
    .newspaper-footer { padding: 1.5rem 2rem; text-align: center; background: rgba(0, 0, 0, 0.015); }
    .footer-stats { display: flex; justify-content: center; gap: 3rem; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--divider-color); }
    .stat-item { display: flex; flex-direction: column; align-items: center; }
    .stat-value { font-family: var(--font-display); font-size: 1.5rem; font-weight: 700; color: var(--accent-primary); }
    .stat-label { font-size: 0.75rem; color: var(--ink-muted); text-transform: uppercase; letter-spacing: 0.1em; }
    .footer-info { font-size: 0.85rem; color: var(--ink-light); }
    .footer-info p { margin: 0.3rem 0; }
    .copyright { font-size: 0.75rem; color: var(--ink-muted); }
    .empty-state { text-align: center; padding: 2rem; color: var(--ink-muted); font-style: italic; }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .article-item { animation: fadeInUp 0.3s ease forwards; }
    .article-item:nth-child(1) { animation-delay: 0.05s; }
    .article-item:nth-child(2) { animation-delay: 0.1s; }
    .article-item:nth-child(3) { animation-delay: 0.15s; }
    .article-item:nth-child(4) { animation-delay: 0.2s; }
    .article-item:nth-child(5) { animation-delay: 0.25s; }
    .article-item:nth-child(6) { animation-delay: 0.3s; }
    .article-item:nth-child(7) { animation-delay: 0.35s; }
    .article-item:nth-child(8) { animation-delay: 0.4s; }
    .article-item:nth-child(9) { animation-delay: 0.45s; }
    .article-item:nth-child(10) { animation-delay: 0.5s; }
    ::selection { background: var(--accent-primary); color: white; }
    ::-webkit-scrollbar { width: 10px; }
    ::-webkit-scrollbar-track { background: var(--paper-bg); }
    ::-webkit-scrollbar-thumb { background: var(--ink-muted); border-radius: 5px; }
    ::-webkit-scrollbar-thumb:hover { background: var(--ink-light); }
    @media (max-width: 1024px) {
        .headline-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 768px) {
        .masthead { padding: 1rem; }
        .masthead-top { flex-direction: column; gap: 0.5rem; font-size: 0.8rem; }
        .title-cn { font-size: 2rem; }
        .title-en { font-size: 0.75rem; }
        .page-nav { padding: 0.8rem 1rem; gap: 0.3rem; }
        .page-btn { padding: 0.5rem 0.8rem; font-size: 0.8rem; }
        .page-btn span { display: none; }
        .page-btn .icon { width: 20px; height: 20px; }
        .action-bar { padding: 0.6rem 1rem; gap: 1rem; flex-wrap: wrap; }
        .theme-selector { width: 100%; justify-content: center; }
        .page { padding: 1rem; }
        .page-title { font-size: 1.4rem; }
        .headline-card { padding: 1rem; }
        .footer-stats { gap: 1.5rem; }
        .stat-value { font-size: 1.2rem; }
    }
    </style>
</head>
<body>
    <div class="paper-texture"></div>
    <div class="newspaper-wrapper">
        <header class="masthead">
            <div class="masthead-top">
                <div class="edition-info">
                    <span class="edition-label" id="edition-label">早间版</span>
                </div>
                <div class="masthead-center">
                    <span id="current-date"></span>
                    <span class="separator">|</span>
                    <span id="weekday"></span>
                </div>
                <div class="masthead-right">
                    <span>第 <span id="issue-number">001</span> 期</span>
                </div>
            </div>
            <div class="masthead-title">
                <div class="title-decoration">✦</div>
                <h1 class="main-title">
                    <span class="title-cn">热榜日报</span>
                    <span class="title-en">THE DAILY HOT</span>
                </h1>
                <div class="title-decoration">✦</div>
            </div>
            <p class="slogan">汇聚全网热点 · 洞察天下风云</p>
        </header>

        <nav class="page-nav">
            <button class="page-btn active" data-page="1">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/><path d="M12 8v8M8 12h8"/></svg>
                <span>头版</span>
            </button>
            <button class="page-btn" data-page="2">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                <span>科技版</span>
            </button>
            <button class="page-btn" data-page="3">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <span>财经版</span>
            </button>
            <button class="page-btn" data-page="4">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
                <span>娱乐版</span>
            </button>
            <button class="page-btn" data-page="5">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>生活版</span>
            </button>
        </nav>

        <div class="action-bar">
            <button id="refresh-btn" class="btn-extra" onclick="window.location.href='/hotlist/refresh'">
                <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><polyline points="1 20 1 14 7 14"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>
                <span>刷新</span>
            </button>
            <div class="update-info">
                <span class="update-label">更新时间</span>
                <span id="last-update"><?= Template::escape($cacheTime) ?></span>
            </div>
            <div class="theme-selector">
                <span class="theme-label">主题</span>
                <div class="theme-options">
                    <button class="theme-btn active" data-theme="default" title="默认"></button>
                    <button class="theme-btn" data-theme="mint" title="薄荷绿"></button>
                    <button class="theme-btn" data-theme="sky" title="天空蓝"></button>
                    <button class="theme-btn" data-theme="sakura" title="樱花粉"></button>
                    <button class="theme-btn" data-theme="lavender" title="薰衣紫"></button>
                </div>
            </div>
            <div class="font-size-selector">
                <span class="font-size-label">字号</span>
                <div class="font-size-options">
                    <button class="font-size-btn active" data-size="small" title="小">小</button>
                    <button class="font-size-btn" data-size="medium" title="中">中</button>
                    <button class="font-size-btn" data-size="large" title="大">大</button>
                </div>
            </div>
        </div>

        <div class="pages-container">
            <div class="pages-wrapper" id="pages-wrapper">
                <section class="page active" id="page-1">
                    <div class="page-header">
                        <h2 class="page-title"><span class="title-ornament">◆</span> 头版要闻 <span class="title-ornament">◆</span></h2>
                        <div class="page-subtitle">今日热点 · 一览无余</div>
                    </div>
                    <div class="headline-grid" id="headline-content"></div>
                </section>
                <section class="page" id="page-2">
                    <div class="page-header">
                        <h2 class="page-title"><span class="title-ornament">◆</span> 科技前沿 <span class="title-ornament">◆</span></h2>
                        <div class="page-subtitle">探索未来 · 创新无限</div>
                    </div>
                    <div class="section-grid" id="tech-content"></div>
                </section>
                <section class="page" id="page-3">
                    <div class="page-header">
                        <h2 class="page-title"><span class="title-ornament">◆</span> 财经纵横 <span class="title-ornament">◆</span></h2>
                        <div class="page-subtitle">市场风云 · 投资先机</div>
                    </div>
                    <div class="section-grid" id="finance-content"></div>
                </section>
                <section class="page" id="page-4">
                    <div class="page-header">
                        <h2 class="page-title"><span class="title-ornament">◆</span> 影视娱乐 <span class="title-ornament">◆</span></h2>
                        <div class="page-subtitle">精彩纷呈 · 乐享生活</div>
                    </div>
                    <div class="section-grid" id="entertainment-content"></div>
                </section>
                <section class="page" id="page-5">
                    <div class="page-header">
                        <h2 class="page-title"><span class="title-ornament">◆</span> 生活百态 <span class="title-ornament">◆</span></h2>
                        <div class="page-subtitle">人间烟火 · 柴米油盐</div>
                    </div>
                    <div class="section-grid" id="life-content"></div>
                </section>
            </div>
        </div>

        <div class="page-controls">
            <button class="page-arrow prev" id="prev-page" disabled>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
            </button>
            <div class="page-indicator">
                <span id="current-page">1</span>
                <span class="separator">/</span>
                <span id="total-pages">5</span>
            </div>
            <button class="page-arrow next" id="next-page">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
            </button>
        </div>

        <footer class="newspaper-footer">
            <div class="footer-stats">
                <div class="stat-item">
                    <span class="stat-value" id="total-platforms">0</span>
                    <span class="stat-label">数据源</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value" id="total-articles">0</span>
                    <span class="stat-label">条目</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value" id="success-rate">0%</span>
                    <span class="stat-label">成功率</span>
                </div>
            </div>
            <div class="footer-info">
                <p>热榜日报 · Powered by <a href="/" style="color: var(--accent-primary);">P2Node</a></p>
                <p class="copyright">数据来源: 各平台公开API</p>
            </div>
        </footer>
    </div>

    <div class="loading-overlay" id="loading">
        <div class="brush-container">
            <div class="brush"></div>
            <div class="brush-trail"></div>
        </div>
    </div>

    <script>
    (function() {
        const siteEmoji = {
            'zhihu': '🤔', 'weibo': '🐦', 'bilibili': '📺', 'toutiao': '📰',
            'baidu': '🔍', 'juejin': '🛠', 'douyin': '🎵', '36kr': '📊',
            'ithome': '💻', 'thepaper': '📰', 'hupu': '🏀', 'github': '🐙',
            'tieba': '📋', 'wallstreetcn': '📈', 'cankaoxiaoxi': '📡',
            'jin10': '💰', 'ifeng': '📰', 'tencent': '🐧', 'sspai': '✍️',
            'solidot': '🔧', 'hackernews': '🐧', 'nowcoder': '👨‍💻',
            'xueqiu': '📊', 'gelonghui': '📈', 'douban': '📖', 'iqiyi': '🎬',
            'zaobao': '📰', 'kaopu': '👍'
        };

        const PlatformMapping = {
            headline: ['zhihu', 'weibo', 'baidu', 'toutiao', 'bilibili', 'tencent', 'ifeng'],
            tech: { row1: ['github', '36kr', 'sspai'], row2: ['ithome', 'hackernews', 'solidot', 'nowcoder'] },
            finance: { row1: ['xueqiu', 'wallstreetcn', 'jin10'], row2: ['gelonghui', 'thepaper', 'cankaoxiaoxi'] },
            entertainment: { row1: ['douyin', 'bilibili', 'douban'], row2: ['iqiyi', 'weibo', 'zaobao', 'kaopu'] },
            life: { row1: ['zhihu', 'tieba', 'juejin'], row2: ['hupu'] }
        };

        let allData = {};
        let currentPage = 1;
        const totalPages = 5;

        // Init
        setCurrentDate();
        setIssueNumber();
        initTheme();
        initFontSize();
        initPageNavigation();
        fetchData();

        function setCurrentDate() {
            const now = new Date();
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('current-date').textContent = now.toLocaleDateString('zh-CN', options);
            const weekdays = ['星期日', '星期一', '星期二', '星期三', '星期四', '星期五', '星期六'];
            document.getElementById('weekday').textContent = weekdays[now.getDay()];
            const hour = now.getHours();
            const label = document.getElementById('edition-label');
            if (hour >= 5 && hour < 12) label.textContent = '早间版';
            else if (hour >= 12 && hour < 18) label.textContent = '午间版';
            else label.textContent = '晚间版';
        }

        function setIssueNumber() {
            const startDate = new Date('2024-01-01');
            const today = new Date();
            const diffDays = Math.ceil(Math.abs(today - startDate) / (1000 * 60 * 60 * 24));
            document.getElementById('issue-number').textContent = String(diffDays).padStart(3, '0');
        }

        function initTheme() {
            const saved = localStorage.getItem('hotlist-theme') || 'default';
            setTheme(saved);
            document.querySelectorAll('.theme-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    setTheme(this.dataset.theme);
                    localStorage.setItem('hotlist-theme', this.dataset.theme);
                });
            });
        }

        function setTheme(theme) {
            document.body.setAttribute('data-theme', theme);
            document.querySelectorAll('.theme-btn').forEach(b => b.classList.toggle('active', b.dataset.theme === theme));
        }

        function initFontSize() {
            const saved = localStorage.getItem('hotlist-fontsize') || 'small';
            setFontSize(saved);
            document.querySelectorAll('.font-size-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    setFontSize(this.dataset.size);
                    localStorage.setItem('hotlist-fontsize', this.dataset.size);
                });
            });
        }

        function setFontSize(size) {
            document.body.setAttribute('data-font-size', size);
            document.querySelectorAll('.font-size-btn').forEach(b => b.classList.toggle('active', b.dataset.size === size));
        }

        function initPageNavigation() {
            document.querySelectorAll('.page-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    goToPage(parseInt(this.dataset.page));
                });
            });
            document.getElementById('prev-page').addEventListener('click', () => { if (currentPage > 1) goToPage(currentPage - 1); });
            document.getElementById('next-page').addEventListener('click', () => { if (currentPage < totalPages) goToPage(currentPage + 1); });
        }

        function goToPage(page) {
            currentPage = page;
            document.getElementById('pages-wrapper').style.transform = `translateX(-${(page - 1) * 100}%)`;
            document.querySelectorAll('.page').forEach((p, i) => p.classList.toggle('active', i === page - 1));
            document.querySelectorAll('.page-btn').forEach(b => b.classList.toggle('active', parseInt(b.dataset.page) === page));
            document.getElementById('current-page').textContent = page;
            document.getElementById('prev-page').disabled = page <= 1;
            document.getElementById('next-page').disabled = page >= totalPages;
        }

        function fetchData() {
            fetch('/hotlist/api/all')
                .then(r => r.json())
                .then(data => {
                    allData = data.results || {};
                    renderAll();
                })
                .catch(() => {
                    document.getElementById('headline-content').innerHTML = '<div class="empty-state">暂无数据，请点击刷新</div>';
                });
        }

        function renderAll() {
            renderHeadline();
            renderSection('tech', 'tech-content');
            renderSection('finance', 'finance-content');
            renderSection('entertainment', 'entertainment-content');
            renderSection('life', 'life-content');
            updateStats();
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
        }

        function renderCard(site, container) {
            const data = allData[site];
            if (!data) return '';
            const emoji = siteEmoji[site] || '📡';
            const items = (data.items || []).slice(0, 10);
            return `<div class="headline-card">
                <div class="card-header">
                    <span style="font-size: 1.2em;">${emoji}</span>
                    <span class="platform-name">${escapeHtml(data.site_name || site)}</span>
                </div>
                <div class="card-content">
                    ${items.length ? items.map((item, i) => `
                        <div class="article-item">
                            <span class="rank">${i + 1}</span>
                            <a href="${escapeHtml(item.url || '#')}" class="article-title" target="_blank" rel="noopener">${escapeHtml(item.title || '')}</a>
                            ${item.hot_value ? `<span class="hot-value">${escapeHtml(String(item.hot_value))}</span>` : ''}
                        </div>
                    `).join('') : '<div class="empty-state">暂无数据</div>'}
                </div>
            </div>`;
        }

        function renderHeadline() {
            const container = document.getElementById('headline-content');
            const sites = PlatformMapping.headline;
            container.innerHTML = sites.map(site => renderCard(site, container)).join('');
        }

        function renderSection(type, containerId) {
            const container = document.getElementById(containerId);
            const mapping = PlatformMapping[type];
            const sites = [...(mapping.row1 || []), ...(mapping.row2 || [])];
            container.innerHTML = sites.map(site => renderCard(site, container)).join('');
        }

        function updateStats() {
            let totalSites = 0, successSites = 0, totalItems = 0;
            Object.values(allData).forEach(r => {
                totalSites++;
                if (r.success) successSites++;
                totalItems += (r.items || []).length;
            });
            document.getElementById('total-platforms').textContent = totalSites;
            document.getElementById('total-articles').textContent = totalItems;
            document.getElementById('success-rate').textContent = totalSites ? Math.round(successSites / totalSites * 100) + '%' : '0%';
        }
    })();
    </script>
</body>
</html>
