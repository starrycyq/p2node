<!-- ===== Hero Section ===== -->
<section class="relative overflow-hidden hero-gradient">
    <!-- Decorative elements -->
    <div class="absolute top-20 left-10 w-72 h-72 bg-brand-400/10 rounded-full blur-3xl float"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-purple-400/10 rounded-full blur-3xl float-delay"></div>

    <div class="relative max-w-6xl mx-auto px-6 pt-24 pb-20 md:pt-32 md:pb-28">
        <div class="text-center" data-aos="fade-up">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-50 border border-brand-100 text-brand-600 text-sm font-medium mb-8">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                </span>
                个人专属空间
            </div>

            <!-- Heading -->
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-6">
                <span class="gradient-text"><?= Template::escape($site['name'] ?? 'P2Node') ?></span>
            </h1>

            <!-- Subtitle -->
            <p class="text-lg md:text-xl text-gray-500 max-w-xl mx-auto mb-10 leading-relaxed">
                <?= Template::escape($site['description'] ?? '我的个人网站') ?>
            </p>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/blog"
                   class="group inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl bg-gradient-to-r from-brand-500 via-purple-500 to-pink-500 text-white font-semibold shadow-xl shadow-brand-500/30 hover:shadow-2xl hover:shadow-brand-500/40 hover:-translate-y-1 transition-all duration-300 pulse-glow">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    阅读博客
                </a>
                <a href="/about"
                   class="gradient-border inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl text-gray-700 font-semibold hover:-translate-y-1 transition-all duration-300">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    关于我
                </a>
            </div>
        </div>
    </div>
</section>

<!-- ===== Content Sections ===== -->
<div class="max-w-6xl mx-auto px-6">

    <!-- Latest Posts -->
    <?php if (!empty($posts)): ?>
    <section class="py-16" data-aos="fade-up">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold tracking-tight">
                <span class="gradient-text">最新文章</span>
            </h2>
            <a href="/blog" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 transition-colors">
                查看全部
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($posts as $i => $post): ?>
            <a href="/blog/<?= $post['id'] ?>"
               class="group glow-card p-6 block"
               data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <div class="flex flex-col h-full">
                    <h3 class="text-lg font-bold text-gray-900 group-hover:text-brand-600 transition-colors mb-3 line-clamp-2">
                        <?= Template::escape($post['title']) ?>
                    </h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-4 flex-1 line-clamp-3">
                        <?= Template::escape(Template::excerpt($post['content'], 120)) ?>
                    </p>
                    <div class="flex items-center gap-3 flex-wrap">
                        <span class="inline-flex items-center gap-1 text-xs text-gray-400">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <?= Template::escape($post['created_at']) ?>
                        </span>
                        <?php if (!empty($post['tags'])): ?>
                        <?php foreach (array_slice($post['tags'], 0, 2) as $tag): ?>
                        <span class="px-2.5 py-0.5 rounded-full bg-brand-50 text-brand-600 text-xs font-medium">
                            <?= Template::escape($tag) ?>
                        </span>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Portfolio -->
    <?php if (!empty($portfolioItems)): ?>
    <section class="py-16" data-aos="fade-up">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold tracking-tight">
                <span class="gradient-text">作品集</span>
            </h2>
            <a href="/portfolio" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 transition-colors">
                查看全部
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($portfolioItems as $i => $item): ?>
            <div class="group glow-card overflow-hidden"
                 data-aos="fade-up" data-aos-delay="<?= $i * 100 ?>">
                <?php if (!empty($item['image'])): ?>
                <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                    <img src="<?= Template::escape($item['image']) ?>"
                         alt="<?= Template::escape($item['title']) ?>"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                         loading="lazy">
                </div>
                <?php endif; ?>
                <div class="p-5">
                    <h3 class="font-bold text-gray-900 mb-2 group-hover:text-brand-600 transition-colors">
                        <?php if (!empty($item['url'])): ?>
                        <a href="<?= Template::escape($item['url']) ?>" target="_blank" rel="noopener" class="flex items-center gap-1">
                            <?= Template::escape($item['title']) ?>
                            <svg class="w-3.5 h-3.5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                        <?php else: ?>
                        <?= Template::escape($item['title']) ?>
                        <?php endif; ?>
                    </h3>
                    <p class="text-sm text-gray-500 line-clamp-2">
                        <?= Template::escape($item['description'] ?? '') ?>
                    </p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Timeline -->
    <?php if (!empty($timelineItems)): ?>
    <section class="py-16" data-aos="fade-up">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold tracking-tight">
                <span class="gradient-text">时间线</span>
            </h2>
            <a href="/timeline" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 transition-colors">
                查看全部
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 p-8">
            <div class="relative pl-8">
                <!-- Timeline line -->
                <div class="absolute left-3 top-2 bottom-2 w-0.5 bg-gradient-to-b from-brand-500 to-purple-500 rounded-full"></div>

                <?php foreach (array_slice($timelineItems, 0, 4) as $item): ?>
                <?php $type = $item['type'] ?? 'note'; ?>
                <div class="relative mb-8 last:mb-0">
                    <!-- Dot -->
                    <div class="absolute -left-5 top-1 w-4 h-4 rounded-full border-2 border-white
                                <?= $type === 'milestone' ? 'bg-brand-500 shadow-lg shadow-brand-500/30' : ($type === 'event' ? 'bg-emerald-500 shadow-lg shadow-emerald-500/30' : 'bg-amber-500 shadow-lg shadow-amber-500/30') ?>">
                    </div>

                    <div class="bg-gray-50 rounded-xl p-4 hover:bg-gray-100 transition-colors">
                        <div class="flex items-start justify-between gap-4">
                            <h3 class="font-semibold text-gray-900"><?= Template::escape($item['title']) ?></h3>
                            <span class="text-xs text-gray-400 whitespace-nowrap flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <?= Template::escape($item['date'] ?? '') ?>
                            </span>
                        </div>
                        <?php if (!empty($item['content'])): ?>
                        <p class="text-sm text-gray-500 mt-2 line-clamp-2">
                            <?= Template::escape(mb_substr($item['content'], 0, 100)) ?>
                        </p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Links -->
    <?php if (!empty($links)): ?>
    <section class="py-16" data-aos="fade-up">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold tracking-tight">
                <span class="gradient-text">友情链接</span>
            </h2>
            <a href="/links" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 transition-colors">
                查看全部
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($links as $i => $link): ?>
            <a href="<?= Template::escape($link['url']) ?>"
               target="_blank"
               rel="noopener"
               class="group flex items-center gap-4 p-4 glow-card hover:border-brand-200"
               data-aos="fade-up" data-aos-delay="<?= $i * 50 ?>">
                <div class="w-10 h-10 rounded-lg bg-brand-50 flex items-center justify-center flex-shrink-0 group-hover:bg-brand-100 transition-colors">
                    <svg class="w-5 h-5 text-brand-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="font-medium text-gray-900 group-hover:text-brand-600 transition-colors truncate">
                        <?= Template::escape($link['title']) ?>
                    </div>
                    <?php if (!empty($link['description'])): ?>
                    <div class="text-xs text-gray-400 truncate mt-0.5">
                        <?= Template::escape($link['description']) ?>
                    </div>
                    <?php endif; ?>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Files -->
    <?php if (!empty($files)): ?>
    <section class="py-16" data-aos="fade-up">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl font-bold tracking-tight">
                <span class="gradient-text">文件分享</span>
            </h2>
            <a href="/files" class="inline-flex items-center gap-1 text-sm font-medium text-brand-600 hover:text-brand-700 transition-colors">
                全部文件
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 divide-y divide-gray-50">
            <?php foreach ($files as $file): ?>
            <div class="flex items-center justify-between px-6 py-4 hover:bg-gray-50 transition-colors">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <span class="font-medium text-gray-900 truncate"><?= Template::escape($file) ?></span>
                </div>
                <a href="/files/download/<?= urlencode($file) ?>"
                   class="ml-4 inline-flex items-center gap-1.5 px-4 py-2 rounded-lg text-sm font-medium text-brand-600 bg-brand-50 hover:bg-brand-100 transition-colors flex-shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    下载
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

</div>
