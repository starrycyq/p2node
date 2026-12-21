<?php
$pc = Template::escape($theme['primary_color'] ?? '#667eea');
$page = max(1, (int)($_GET['page'] ?? ($page ?? 1)));
$perPage = 20;
$total = count($apis ?? []);
$totalPages = max(1, ceil($total / $perPage));
$offset = ($page - 1) * $perPage;
$pagedApis = array_slice($apis ?? [], $offset, $perPage);
?>
<style>
/* ===== Breadcrumb ===== */
.api-breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.88em;
    color: var(--text-muted);
    margin-bottom: 28px;
    flex-wrap: wrap;
    padding: 10px 0;
}
.api-breadcrumb a {
    color: <?= $pc ?>;
    text-decoration: none;
    font-weight: 500;
    transition: opacity 0.2s;
}
.api-breadcrumb a:hover { opacity: 0.75; }
.api-breadcrumb .sep { color: #ccc; font-size: 0.75em; }
.api-breadcrumb .current { color: var(--text-secondary); font-weight: 500; }

/* ===== Category Header ===== */
.api-cat-header {
    margin-bottom: 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
}
.api-cat-header h1 {
    font-size: 2em;
    font-weight: 800;
    letter-spacing: -0.6px;
    background: linear-gradient(135deg, <?= $pc ?>, #7c3aed);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.api-cat-header .cat-meta {
    display: flex;
    align-items: center;
    gap: 10px;
}
.api-cat-header .cat-count {
    font-size: 0.85em;
    font-weight: 600;
    padding: 6px 16px;
    background: <?= $pc ?>10;
    color: <?= $pc ?>;
    border-radius: 20px;
}

/* ===== API Cards ===== */
.api-card-list { display: flex; flex-direction: column; gap: 14px; }
.api-row {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #fff;
    border-radius: var(--radius);
    border: 1px solid var(--border);
    box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    padding: 20px 24px;
    transition: all 0.25s;
    position: relative;
    overflow: hidden;
}
.api-row:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    border-color: <?= $pc ?>40;
}
.api-row::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 4px;
    height: 100%;
    background: <?= $pc ?>;
    border-radius: 4px 0 0 4px;
    opacity: 0;
    transition: opacity 0.25s;
}
.api-row:hover::before { opacity: 1; }
.api-row .api-info { flex: 1; min-width: 0; }
.api-row .api-info h3 { font-size: 1em; font-weight: 600; margin-bottom: 4px; }
.api-row .api-info h3 a {
    color: <?= $pc ?>;
    text-decoration: none;
    transition: opacity 0.2s;
}
.api-row .api-info h3 a:hover { opacity: 0.75; }
.api-row .api-info .api-desc {
    color: var(--text-muted);
    font-size: 0.86em;
    line-height: 1.5;
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.api-row .api-tags { display: flex; gap: 6px; flex-wrap: wrap; }
.api-row .api-type-tag {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 12px;
    font-size: 0.73em;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.api-row .api-actions { flex-shrink: 0; }
.api-row .api-actions .btn {
    white-space: nowrap;
    padding: 8px 18px;
    font-size: 0.84em;
}

/* ===== Pagination ===== */
.api-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
    margin-top: 36px;
    flex-wrap: wrap;
}
.api-pagination a,
.api-pagination span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 42px;
    height: 42px;
    padding: 0 16px;
    border-radius: 50px;
    text-decoration: none;
    font-size: 0.88em;
    font-weight: 500;
    transition: all 0.2s;
    border: 1.5px solid #e8e8e8;
    background: #fff;
    color: #666;
}
.api-pagination a:hover {
    border-color: <?= $pc ?>;
    color: <?= $pc ?>;
    background: <?= $pc ?>06;
}
.api-pagination .active {
    background: <?= $pc ?>;
    border-color: <?= $pc ?>;
    color: #fff;
    font-weight: 700;
    box-shadow: 0 4px 14px <?= $pc ?>44;
}
.api-pagination .nav-link {
    border: none;
    background: transparent;
    color: <?= $pc ?>;
    font-weight: 600;
    padding: 0 10px;
}
.api-pagination .nav-link:hover {
    background: <?= $pc ?>08;
    color: <?= $pc ?>;
}

/* ===== Empty ===== */
.api-cat-empty {
    text-align: center;
    padding: 60px 24px;
}
.api-cat-empty .empty-icon { font-size: 3em; margin-bottom: 12px; opacity: 0.5; }
.api-cat-empty h3 { font-size: 1.1em; color: var(--text); margin-bottom: 6px; }
.api-cat-empty p { color: var(--text-muted); font-size: 0.9em; }

@media (max-width: 768px) {
    .api-row { flex-direction: column; align-items: stretch; padding: 16px; }
    .api-row .api-actions { align-self: flex-end; }
    .api-cat-header h1 { font-size: 1.5em; }
}
</style>

<div class="container">
    <nav class="api-breadcrumb">
        <a href="/">🏠 首页</a>
        <span class="sep">▸</span>
        <a href="/public-api">API 聚合</a>
        <span class="sep">▸</span>
        <span class="current"><?= Template::escape($category) ?></span>
    </nav>

    <div class="api-cat-header">
        <h1><?= Template::escape($category) ?></h1>
        <div class="cat-meta">
            <span class="cat-count">📦 <?= Template::escape($total) ?> 个API</span>
        </div>
    </div>

    <?php if (!empty($pagedApis)): ?>
    <div class="api-card-list">
        <?php foreach ($pagedApis as $api):
            $t = $api['type'] ?? 'rest';
            $typeStyle = $t === 'json' ? 'background:#dcfce7;color:#166534;' : ($t === 'image' ? 'background:#fef3c7;color:#92400e;' : 'background:#dbeafe;color:#1e40af;');
        ?>
        <div class="api-row">
            <div class="api-info">
                <h3>
                    <a href="/public-api/view/<?= urlencode($category) ?>/<?= urlencode($api['name']) ?>">
                        <?= Template::escape($api['name']) ?>
                    </a>
                </h3>
                <p class="api-desc"><?= Template::escape($api['description']) ?></p>
                <div class="api-tags">
                    <span class="api-type-tag" style="<?= $typeStyle ?>"><?= Template::escape($t) ?></span>
                    <?php if ($api['cors']): ?>
                    <span class="api-type-tag" style="background:#dcfce7;color:#166534;">CORS ✓</span>
                    <?php else: ?>
                    <span class="api-type-tag" style="background:#fee2e2;color:#991b1b;">CORS ✗</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="api-actions">
                <a href="/public-api/view/<?= urlencode($category) ?>/<?= urlencode($api['name']) ?>" class="btn btn-sm">
                    查看详情 →
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="api-pagination">
        <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>" class="nav-link">‹ 上一页</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>" class="<?= $i === $page ? 'active' : '' ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>" class="nav-link">下一页 ›</a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
    <?php else: ?>
    <div class="api-cat-empty">
        <div class="empty-icon">📭</div>
        <h3>该分类下暂无 API</h3>
        <p>返回 <a href="/public-api">API 目录</a> 查看更多</p>
    </div>
    <?php endif; ?>
</div>