<?php
$emojiMap = [
    'Animals' => '🐾', 'Anime' => '🎬', 'Art & Design' => '🎨', 'Books' => '📚',
    'Business' => '💼', 'Calendar' => '📅', 'Cloud' => '☁️',
    'Continuous Integration' => '🔄', 'Cryptocurrency' => '₿',
    'Currency Exchange' => '💱', 'Data Validation' => '✅',
    'Development' => '💻', 'Documents' => '📄', 'Environment' => '🌍',
    'Events' => '📌', 'Finance' => '💰', 'Food & Drink' => '🍔',
    'Gaming' => '🎮', 'Geocoding' => '📍', 'Government' => '🏛️',
    'Health' => '🏥', 'Holidays' => '🎄', 'Image & Video' => '🖼️',
    'IP Address' => '🌐', 'JSON' => '🔗', 'Machine Learning' => '🤖',
    'Music' => '🎵', 'News' => '📰', 'Open Data' => '📊',
    'Open Source' => '🌟', 'Patent' => '📜', 'Personality' => '👤',
    'Phone' => '📱', 'Photography' => '📷', 'Podcasts' => '🎙️',
    'Programming' => '💻', 'Science' => '🔬', 'Security' => '🔒',
    'Shopping' => '🛒', 'Social' => '👥', 'Sports' => '⚽',
    'Text Analysis' => '📝', 'Tracking' => '📡', 'Transportation' => '🚗',
    'URL Shortener' => '🔗', 'Video' => '🎬', 'Weather' => '🌤️',
];
function getEmoji($name) {
    global $emojiMap;
    return $emojiMap[$name] ?? '🔌';
}
$pc = Template::escape($theme['primary_color'] ?? '#667eea');
$borderColors = ['#6366f1', '#f093fb', '#4facfe', '#43e97b', '#fa709a', '#a18cd1', '#fbc2eb', '#f5576c', '#4facfe', '#00f2fe'];
$bcIdx = 0;
?>
<style>
/* ===== Hero Banner ===== */
.api-hero {
    position: relative;
    margin-bottom: 32px;
    border-radius: var(--radius-lg);
    overflow: hidden;
    background: linear-gradient(135deg, <?= $pc ?> 0%, #7c3aed 50%, #a855f7 100%);
    padding: 52px 44px;
    text-align: center;
}
.api-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -15%;
    width: 450px;
    height: 450px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
    animation: heroFloat 8s ease-in-out infinite;
}
.api-hero::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -10%;
    width: 350px;
    height: 350px;
    border-radius: 50%;
    background: rgba(255,255,255,0.04);
    animation: heroFloat 6s ease-in-out infinite reverse;
}
@keyframes heroFloat {
    0%, 100% { transform: translate(0, 0) scale(1); }
    50% { transform: translate(30px, -20px) scale(1.1); }
}
.api-hero h1 {
    color: #fff;
    font-size: 2.6em;
    font-weight: 800;
    letter-spacing: -0.8px;
    margin-bottom: 10px;
    position: relative;
    z-index: 1;
    text-shadow: 0 2px 10px rgba(0,0,0,0.15);
}
.api-hero p {
    color: rgba(255,255,255,0.85);
    font-size: 1.1em;
    position: relative;
    z-index: 1;
    max-width: 500px;
    margin: 0 auto;
}

/* ===== Stats ===== */
.api-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 32px;
}
.api-stat {
    background: #fff;
    border-radius: var(--radius);
    padding: 24px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    border: 1px solid var(--border);
    text-align: center;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}
.api-stat:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 35px rgba(0,0,0,0.09);
}
.api-stat::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    border-radius: 3px 3px 0 0;
}
.api-stat:nth-child(1)::after { background: linear-gradient(90deg, <?= $pc ?>, #7c3aed); }
.api-stat:nth-child(2)::after { background: linear-gradient(90deg, #f093fb, #f5576c); }
.api-stat:nth-child(3)::after { background: linear-gradient(90deg, #4facfe, #00f2fe); }
.api-stat .stat-icon { font-size: 2em; margin-bottom: 8px; }
.api-stat .stat-value {
    font-size: 2.2em;
    font-weight: 800;
    line-height: 1.2;
    letter-spacing: -0.5px;
}
.api-stat .stat-label {
    color: var(--text-muted);
    font-size: 0.84em;
    margin-top: 4px;
    font-weight: 500;
}

/* ===== Search ===== */
.api-search {
    position: relative;
    margin-bottom: 32px;
    max-width: 560px;
    margin-left: auto;
    margin-right: auto;
}
.api-search .search-icon {
    position: absolute;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 1.1em;
    color: #bbb;
    pointer-events: none;
    z-index: 1;
}
.api-search input {
    width: 100%;
    padding: 15px 22px 15px 50px;
    border: 2px solid #e8e8e8;
    border-radius: 50px;
    font-size: 0.95em;
    outline: none;
    transition: all 0.25s;
    background: #fff;
    color: var(--text);
    font-family: inherit;
    box-sizing: border-box;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
}
.api-search input:focus {
    border-color: <?= $pc ?>;
    box-shadow: 0 0 0 4px <?= $pc ?>18, 0 4px 16px rgba(0,0,0,0.06);
}

/* ===== Category Grid ===== */
.api-category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 18px;
}
.api-category-card {
    text-decoration: none;
    color: inherit;
    display: block;
}
.api-category-card .card-inner {
    background: #fff;
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(0,0,0,0.04);
    padding: 24px;
    transition: all 0.3s;
    height: 100%;
    position: relative;
    overflow: hidden;
}
.api-category-card .card-inner::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    border-radius: 4px 0 0 4px;
    transition: width 0.3s;
}
.api-category-card:hover .card-inner {
    transform: translateY(-5px);
    box-shadow: 0 14px 44px rgba(0,0,0,0.1);
    border-color: transparent;
}
.api-category-card:hover .card-inner::before {
    width: 6px;
}
.api-category-card .card-icon {
    font-size: 2.6em;
    margin-bottom: 12px;
    line-height: 1;
}
.api-category-card .card-name {
    font-size: 1.05em;
    font-weight: 700;
    color: <?= $pc ?>;
    margin-bottom: 6px;
    letter-spacing: -0.2px;
}
.api-category-card .card-count {
    display: inline-block;
    font-size: 0.78em;
    font-weight: 600;
    padding: 4px 12px;
    background: <?= $pc ?>10;
    color: <?= $pc ?>;
    border-radius: 20px;
    margin-bottom: 14px;
}
.api-category-card .card-preview {
    color: var(--text-muted);
    font-size: 0.84em;
    line-height: 1.8;
}
.api-category-card .card-preview div {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    padding: 2px 0;
}
.api-category-card .card-preview div::before {
    content: '· ';
    color: #ccc;
    font-weight: bold;
}

/* ===== Empty State ===== */
.api-empty {
    text-align: center;
    padding: 80px 24px;
}
.api-empty .empty-icon { font-size: 4em; margin-bottom: 16px; opacity: 0.5; }
.api-empty h3 { font-size: 1.15em; font-weight: 600; margin-bottom: 8px; color: var(--text); }
.api-empty p { color: var(--text-muted); font-size: 0.9em; }

/* ===== Responsive ===== */
@media (max-width: 768px) {
    .api-hero { padding: 32px 22px; border-radius: var(--radius); }
    .api-hero h1 { font-size: 1.8em; }
    .api-hero p { font-size: 0.95em; }
    .api-stats { grid-template-columns: repeat(3, 1fr); gap: 8px; }
    .api-stat { padding: 16px 10px; }
    .api-stat .stat-value { font-size: 1.5em; }
    .api-stat .stat-icon { font-size: 1.5em; }
    .api-category-grid { grid-template-columns: 1fr; }
}
</style>

<div class="container">
    <!-- Hero -->
    <div class="api-hero">
        <h1>🔌 公共 API 聚合目录</h1>
        <p>精心收集整理的互联网公共 API 接口，助你快速开发</p>
    </div>

    <!-- Stats -->
    <div class="api-stats">
        <div class="api-stat">
            <div class="stat-icon">📡</div>
            <div class="stat-value" style="background: linear-gradient(135deg, <?= $pc ?>, #7c3aed); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= Template::escape($summary['total'] ?? 0) ?></div>
            <div class="stat-label">API 接口总数</div>
        </div>
        <div class="api-stat">
            <div class="stat-icon">📂</div>
            <div class="stat-value" style="background: linear-gradient(135deg, #f093fb, #f5576c); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= Template::escape($summary['categories'] ?? 0) ?></div>
            <div class="stat-label">全部分类</div>
        </div>
        <div class="api-stat">
            <div class="stat-icon">🧪</div>
            <div class="stat-value" style="background: linear-gradient(135deg, #4facfe, #00f2fe); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"><?= Template::escape($summary['total'] ?? 0) ?></div>
            <div class="stat-label">可测试接口</div>
        </div>
    </div>

    <!-- Search -->
    <div class="api-search">
        <span class="search-icon">🔍</span>
        <input type="text" id="searchBox" placeholder="搜索分类名称...">
    </div>

    <!-- Category Grid -->
    <?php if (!empty($apis)): ?>
    <div class="api-category-grid" id="categoryGrid">
        <?php foreach ($apis as $categoryName => $category): $color = $borderColors[$bcIdx++ % count($borderColors)]; ?>
        <a href="/public-api/category/<?= urlencode($categoryName) ?>" class="api-category-card">
            <div class="card-inner" style="--cat-color: <?= $color ?>;">
                <div class="card-icon"><?= Template::escape(getEmoji($categoryName)) ?></div>
                <div class="card-name"><?= Template::escape($categoryName) ?></div>
                <span class="card-count"><?= Template::escape($category['count']) ?> 个API</span>
                <?php if (!empty($category['apis'])): ?>
                <div class="card-preview">
                    <?php foreach (array_slice($category['apis'], 0, 4) as $api): ?>
                    <div><?= Template::escape($api['name']) ?></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="api-empty">
        <div class="empty-icon">📭</div>
        <h3>暂无数据</h3>
        <p>API 目录正在建设中，请稍后再来</p>
    </div>
    <?php endif; ?>
</div>

<script>
(function() {
    var searchBox = document.getElementById('searchBox');
    if (!searchBox) return;
    searchBox.addEventListener('input', function() {
        var query = this.value.toLowerCase();
        var cards = document.querySelectorAll('.api-category-card');
        var found = false;
        cards.forEach(function(card) {
            var name = (card.querySelector('.card-name') || {}).textContent || '';
            if (name.toLowerCase().includes(query)) {
                card.style.display = '';
                found = true;
            } else {
                card.style.display = 'none';
            }
        });
    });
})();
</script>