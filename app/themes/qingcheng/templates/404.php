<?php
/**
 * 清诚主题 · 404 页面模板
 * 东方人文编辑风(朱砂印章 + 宋体大字 + 宣纸留白)
 *
 * 本文件为内容片段,会被 layout.php 包裹。
 * 可用变量:
 *   - $title (string) = '页面未找到'
 */
?>
<section data-aos="fade-up"
         style="min-height:60vh;display:flex;align-items:center;justify-content:center;background:var(--qc-background);padding:80px 24px;">
    <div class="text-center" style="max-width:560px;">
        <!-- 朱砂大印章 -->
        <div style="display:flex;justify-content:center;margin-bottom:32px;">
            <span class="qc-seal" style="width:80px;height:80px;font-size:40px;transform:rotate(-8deg);">失</span>
        </div>

        <!-- 宋体大字 -->
        <h1 class="qc-serif"
            style="font-size:64px;font-weight:700;color:var(--qc-foreground);letter-spacing:0.05em;line-height:1.2;">
            四十肆
        </h1>

        <!-- mono 小字 -->
        <div class="qc-mono"
             style="font-size:13px;letter-spacing:0.2em;color:var(--qc-muted-foreground);margin-top:16px;">
            PAGE NOT FOUND · 页面未找到
        </div>

        <!-- 文案 -->
        <p class="qc-sans"
           style="font-size:16px;color:var(--qc-secondary);margin-top:32px;line-height:1.8;">
            您所寻之物,或已散入山岚。
        </p>

        <!-- 返回首页 -->
        <div style="margin-top:40px;">
            <a class="qc-cta-solid" href="/">回到首页</a>
        </div>
    </div>
</section>
