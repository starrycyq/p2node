# 清诚 · 东方人文编辑风主题

> 宣纸米白 / 浓墨 / 朱砂红 · 思源宋体 + 思源黑体
> 东方哲学与 AI 创造之力的交汇之处。

PHPNode 框架的「清诚」主题包,提供完整的东方人文编辑风设计系统。克制、有温度、文人感,贴合修行 / 哲学 / 技术混合的个人 IP。

## 设计理念

### 配色系统
以宣纸米白 `#F4EFE3` 为底,浓墨 `#1C1917` 为字,朱砂红 `#9F1239` 为唯一强调色,远山黛 `#3F4A52` 为次要色。配色取自传统书画材料:宣纸的温润、浓墨的厚重、朱砂印章的点睛。暗色模式「墨韵夜读」以深墨为底、米色为字、浅朱为强调,夜色下更柔。

核心原则:**朱砂仅点睛**——印章、编号、hover、强调词用朱砂,绝不大面积铺底。背景永远留给宣纸米白。

### 字体系统
思源宋体(Noto Serif SC)做标题与品牌字,承担文人气质;思源黑体(Noto Sans SC)做正文,保证可读性;JetBrains Mono 做数字、代码、日期、编号,承担编辑感与精确感。三栈字体各司其职,不混用。

### 视觉原则
- **扁平纸张感**:仅用底色层次(宣纸 / 提白卡 / 浅米褐)区分深度,不用阴影制造立体
- **编辑式留白**:section 间垂直间距 80-128px,内容最大宽度 1200px,左右大边距
- **细线分隔**:1px 米褐边框 `#D9CFB8` 分隔内容,不用粗线、不用阴影、不用渐变
- **极小圆角**:`--qc-radius-sm/md/lg = 2px/4px/6px`,多数直角,仅卡片和按钮用极小圆角

## 快速开始

### 在 PHPNode 中启用
1. 将 `app/themes/qingcheng/` 目录放入框架主题目录
2. 编辑 `app/data/config.json`,把 `theme` 字段改为 `"qingcheng"`
3. 框架自动加载 `theme.json` 并注入主题资源

### 独立使用(脱离 PHPNode)
此主题包也可独立使用。在任意 HTML 页面引入 CSS + 悬浮工具即可:

```html
<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <title>我的页面 · 清诚主题</title>
  <!-- 设计 Token -->
  <link rel="stylesheet" href="/themes/qingcheng/tokens.css">
  <!-- 组件类 -->
  <link rel="stylesheet" href="/themes/qingcheng/components.css">
  <!-- 文章排版(按需) -->
  <link rel="stylesheet" href="/themes/qingcheng/prose.css">
  <!-- Lucide 图标 -->
  <script src="https://unpkg.com/lucide@1.8.0/dist/umd/lucide.min.js"></script>
</head>
<body class="min-h-screen">
  <!-- 正文:容器加 article-content 即得阅读排版 -->
  <article class="article-content" style="max-width:720px;margin:0 auto;">
    <h2>标题</h2>
    <p>正文段落。</p>
  </article>

  <!-- 悬浮工具(可选) -->
  <link rel="stylesheet" href="/themes/qingcheng/floating-tools.css">
  <?php include __DIR__ . '/themes/qingcheng/floating-tools.html'; ?>
  <script src="/themes/qingcheng/floating-tools.js"></script>
  <script>lucide.createIcons();</script>
</body>
</html>
```

## 设计 Token

### 配色(亮色 · 宣纸米白)

| Token | 色值 | 语义 |
|-------|------|------|
| `--qc-background` | `#F4EFE3` | 宣纸米白(主背景) |
| `--qc-foreground` | `#1C1917` | 浓墨(正文) |
| `--qc-card` | `#FBF7EC` | 提白卡面(卡片) |
| `--qc-card-foreground` | `#1C1917` | 卡片内文字 |
| `--qc-popover` | `#FBF7EC` | 浮层背景 |
| `--qc-popover-foreground` | `#1C1917` | 浮层文字 |
| `--qc-primary` | `#9F1239` | 朱砂红(唯一强调色) |
| `--qc-primary-foreground` | `#FBF7EC` | 朱砂上的文字 |
| `--qc-muted` | `#EAE2CF` | 浅米褐(次要背景) |
| `--qc-muted-foreground` | `#6B6357` | 灰墨(辅助文字) |
| `--qc-secondary` | `#3F4A52` | 远山黛(次要文字与图标) |
| `--qc-secondary-foreground` | `#FBF7EC` | 远山黛上的文字 |
| `--qc-border` | `#D9CFB8` | 米褐边(分隔线) |
| `--qc-input` | `#D9CFB8` | 输入框边 |
| `--qc-ring` | `#9F1239` | 聚焦环 |
| `--qc-destructive` | `#9F1239` | 错误/危险 |
| `--qc-success` | `#4D7C5A` | 苔绿(成功) |
| `--qc-warning` | `#B45309` | 赭石(警告) |

### 配色(暗色 · 墨韵夜读 `.dark`)

| Token | 色值 | 语义 |
|-------|------|------|
| `--qc-background` | `#14110E` | 深墨(主背景) |
| `--qc-foreground` | `#EAE2CF` | 米色字 |
| `--qc-card` | `#1E1A16` | 深墨卡面 |
| `--qc-primary` | `#E879A1` | 浅朱(夜色下更柔) |
| `--qc-muted` | `#2A241E` | 次要背景 |
| `--qc-muted-foreground` | `#A89E88` | 辅助文字 |
| `--qc-secondary` | `#8A95A0` | 次要文字 |
| `--qc-border` | `#332C25` | 米褐边(暗) |

### 字体

| Token | 字体栈 | 用途 |
|-------|--------|------|
| `--qc-font-serif` | `"Noto Serif SC", "Source Han Serif SC", "Songti SC", serif` | 标题与品牌字 |
| `--qc-font-sans` | `"Noto Sans SC", "Inter", system-ui, -apple-system, sans-serif` | 正文 |
| `--qc-font-mono` | `"JetBrains Mono", "Fira Code", ui-monospace, monospace` | 数字 / 代码 / 日期 / 编号 |

### 圆角

| Token | 值 | 用途 |
|-------|----|------|
| `--qc-radius-sm` | `2px` | 输入框、小标签 |
| `--qc-radius-md` | `4px` | 按钮、卡片 |
| `--qc-radius-lg` | `6px` | 浮层、大卡片 |

多数元素直角,仅卡片和按钮用极小圆角。

## 组件类

| 类名 | 用途 | 示例 |
|------|------|------|
| `.qc-serif` | 应用宋体 | `<h2 class="qc-serif">标题</h2>` |
| `.qc-sans` | 应用黑体 | `<p class="qc-sans">正文</p>` |
| `.qc-mono` | 应用 Mono | `<span class="qc-mono">2026.07</span>` |
| `.qc-seal` | 朱砂印章方块 | `<span class="qc-seal">诚</span>` |
| `.qc-underline` | 下划线悬停生长 | `<a class="qc-underline">链接</a>` |
| `.qc-nav-link` | 导航链接 | `<a class="qc-nav-link">博客</a>` |
| `.qc-row-hover` | 行 hover 朱砂 | `<a class="qc-row-hover">列表项</a>` |
| `.qc-divide` | 细线分隔列表 | `<ul class="qc-divide">` |
| `.qc-tag-seal` | 朱砂小标签 | `<span class="qc-tag-seal">修行</span>` |
| `.qc-cta-solid` | 实心 CTA 按钮 | `<a class="qc-cta-solid">联系清诚</a>` |
| `.no-scrollbar` | 隐藏滚动条 | `<div class="no-scrollbar">` |

## 文章排版系统

`prose.css` 提供完整的正文排版。容器加 `class="article-content"`,自动覆盖以下元素:

- 标题层级 `h2`-`h6`(宋体,朱砂点睛)
- 段落 `p`(黑体,行高 1.85)
- 行内强调 `strong` / `em` / `mark` / `del`
- 链接 `a`(朱砂下划线)
- 引用 `blockquote` + `cite`(朱砂左竖线,宋体斜体)
- 代码块 `pre`(浓墨底,非紫色)
- 行内代码 `code`(浅米褐底,朱砂字)
- 列表 `ul` / `ol`(朱砂编号)
- 图片 `figure` + `figcaption`(「图 ·」前缀)
- 表格 `table`(宋体表头,hover 行)
- 分隔线 `hr`(朱砂菱形点)

示例:

```html
<div class="article-content" style="max-width:720px;">
  <h2>诚是本源,不是规范</h2>
  <p>道德是人与人之间的契约,而诚是事物与自身之间的契约。</p>
  <blockquote>
    <p>诚者,天之道也;诚之者,人之道也。</p>
    <cite>《中庸》</cite>
  </blockquote>
  <pre><code>def generate(model, prompt):
    return model.predict_next(prompt)</code></pre>
</div>
```

## 悬浮工具

三件套:`floating-tools.html` + `floating-tools.css` + `floating-tools.js`。

功能:
- 右下角诚印章按钮,点击触发联系面板
- 联系面板含语音 / 视频通话入口 + 留言表单(称呼 / 联系方式 / 留言内容)
- 回到顶部按钮,滚动超过 320px 显现
- 联系面板支持 ESC 键关闭、点击遮罩关闭
- 响应 `prefers-reduced-motion`,减少动效

依赖:Lucide Icons CDN(用于 phone / video / x / arrow-up 图标)。

## 二次定制

### 修改配色
只需改 `tokens.css` 的 `:root` 变量。例如把朱砂红改成靛蓝:

```css
:root {
  --qc-primary: #4338CA;          /* 靛蓝替代朱砂 */
  --qc-primary-foreground: #FBF7EC;
  --qc-ring: #4338CA;
  --qc-destructive: #4338CA;
}
```

### 修改字体
改三个字体变量 + Google Fonts 引入:

```css
:root {
  --qc-font-serif: "Source Han Serif SC", "Songti SC", serif;
  --qc-font-sans: "PingFang SC", system-ui, sans-serif;
  --qc-font-mono: "Fira Code", ui-monospace, monospace;
}
```

### 添加新组件
把新组件类加到 `components.css`,保持 `qc-` 前缀约定:

```css
.qc-new-component {
  /* ... */
}
```

## 文件清单

| 文件 | 用途 | 依赖 |
|------|------|------|
| `theme.json` | 主题元数据(对齐框架 theme.json 格式) | - |
| `tokens.css` | 设计 token(配色 + 字体 + 圆角) | Google Fonts |
| `components.css` | 组件类样式(字体 / 印章 / 导航 / 标签) | tokens.css |
| `prose.css` | 文章正文排版系统(全元素覆盖) | tokens.css |
| `floating-tools.css` | 悬浮工具样式(联系面板 + 回到顶部) | tokens.css |
| `floating-tools.html` | 悬浮工具 HTML snippet(供 PHP include) | - |
| `floating-tools.js` | 悬浮工具交互逻辑 | floating-tools.html |
| `README.md` | 本文档 | - |
| `assets/` | 静态资源目录(logo / 印章 / favicon) | - |
| `templates/blog-post.tpl.php` | 博客文章 PHP 模板 | 全部 CSS |
| `templates/knowledge-article.tpl.php` | 知识库文章 PHP 模板 | 全部 CSS |
| `templates/sample-post.json` | 示例文章数据 | - |

## 开源许可

此主题随 PHPNode 框架一同开源,许可同框架。如独立使用,请保留「清诚」品牌字样作为署名。

## 设计参考

- 东方古籍版式(宋体竖排、朱砂批注、宣纸留白)
- 现代编辑设计(The New Yorker 中文版气质、编辑式不对称排版)
- 极简主义平面设计(无装饰、细线、留白)
- 配色灵感:宣纸、浓墨、朱砂印章的传统书画材料
