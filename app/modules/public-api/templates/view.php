<?php
$pc = Template::escape($theme['primary_color'] ?? '#667eea');
$t = $api['type'] ?? 'rest';
$reqUrl = $api['request_example'] ?? $api['url'];
$eru = Template::escape($reqUrl);
$eurl = Template::escape($api['url']);
$ename = Template::escape($api['name']);
$edesc = Template::escape($api['description']);
$eusage = Template::escape($api['usage'] ?? '');
$eresp = Template::escape($api['response_example'] ?? '');
$ecat = Template::escape($category);
?>
<style>
.breadcrumb {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9em;
    color: #999;
    margin-bottom: 25px;
    flex-wrap: wrap;
}
.breadcrumb a {
    color: <?= $pc ?>;
    text-decoration: none;
    transition: var(--transition);
}
.breadcrumb a:hover {
    opacity: 0.8;
}
.breadcrumb .sep {
    color: #ccc;
    font-size: 0.8em;
}
.breadcrumb .current {
    color: #333;
    font-weight: 500;
}
.overview-card {
    border-radius: var(--radius);
    background: #fff;
    box-shadow: var(--shadow-sm);
    border: 1px solid #f0f0f0;
    padding: 28px;
    margin-bottom: 24px;
    position: relative;
    overflow: hidden;
}
.overview-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(180deg, <?= $pc ?>, #764ba2);
    border-radius: 0 4px 4px 0;
}
.feature-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    gap: 16px;
    margin-top: 16px;
}
@media (max-width: 768px) {
    .feature-grid {
        grid-template-columns: 1fr;
    }
}
.feature-card {
    background: #f8f9fc;
    border-radius: var(--radius-sm);
    padding: 20px;
    border: 1px solid #edf0f5;
    transition: var(--transition);
}
.feature-card:hover {
    background: #fff;
    box-shadow: var(--shadow-sm);
    transform: translateY(-2px);
}
.feature-card h4 {
    font-size: 0.95em;
    color: <?= $pc ?>;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.feature-card p, .feature-card table {
    font-size: 0.92em;
    color: #555;
    line-height: 1.7;
}
.feature-card table {
    width: 100%;
    border-collapse: collapse;
}
.feature-card table th {
    text-align: left;
    padding: 6px 10px 6px 0;
    border-bottom: 1px solid #e0e0e0;
    color: #888;
    font-weight: 500;
    font-size: 0.85em;
}
.feature-card table td {
    padding: 6px 10px 6px 0;
    border-bottom: 1px solid #f0f0f0;
    font-family: monospace;
    font-size: 0.9em;
}
.tab-bar {
    display: flex;
    gap: 0;
    margin-bottom: 0;
    border-bottom: 2px solid #e8e8e8;
}
.tab-btn {
    padding: 12px 24px;
    border: none;
    background: transparent;
    color: #999;
    font-size: 0.9em;
    cursor: pointer;
    transition: var(--transition);
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    font-weight: 500;
}
.tab-btn:hover {
    color: <?= $pc ?>;
}
.tab-btn.active {
    color: <?= $pc ?>;
    border-bottom-color: <?= $pc ?>;
}
.code-block {
    background: #1e1e1e;
    border-radius: 0 0 var(--radius-sm) var(--radius-sm);
    padding: 20px;
    position: relative;
}
.copy-tag {
    position: absolute;
    top: 12px;
    right: 12px;
    font-size: 0.75em;
    background: #333;
    color: #aaa;
    cursor: pointer;
    padding: 4px 12px;
    border-radius: 4px;
    transition: var(--transition);
}
.copy-tag:hover {
    background: #444;
    color: #fff;
}
.copy-tag[copied] {
    background: #d4edda !important;
    color: #155724 !important;
}
.test-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 32px;
    border: none;
    border-radius: 50px;
    background: linear-gradient(135deg, <?= $pc ?>, #764ba2);
    color: #fff;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: 0 4px 14px <?= $pc ?>44;
}
.test-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px <?= $pc ?>44;
}
.test-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}
.spinner {
    display: inline-block;
    width: 18px;
    height: 18px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.6s linear infinite;
}
@keyframes spin {
    to { transform: rotate(360deg); }
}
.response-tabs {
    display: flex;
    gap: 0;
    border-bottom: 2px solid #e8e8e8;
    margin-bottom: 12px;
}
.response-tab {
    padding: 10px 20px;
    border: none;
    background: transparent;
    color: #999;
    font-size: 0.88em;
    cursor: pointer;
    transition: var(--transition);
    border-bottom: 2px solid transparent;
    margin-bottom: -2px;
    font-weight: 500;
}
.response-tab:hover {
    color: <?= $pc ?>;
}
.response-tab.active {
    color: <?= $pc ?>;
    border-bottom-color: <?= $pc ?>;
}
.parse-image {
    max-width: 100%;
    border-radius: var(--radius-sm);
    box-shadow: var(--shadow-sm);
    margin: 8px 0;
}
.parse-text {
    font-size: 1.6em;
    font-weight: 600;
    color: #333;
    line-height: 1.5;
    padding: 20px;
    background: linear-gradient(135deg, #f8f9fc, #eef1f8);
    border-radius: var(--radius-sm);
    border-left: 4px solid <?= $pc ?>;
    margin: 8px 0;
}
.parse-error {
    padding: 14px 18px;
    background: #fdf0ef;
    border: 1px solid #f5c6cb;
    border-left: 4px solid #dc3545;
    border-radius: var(--radius-sm);
    color: #721c24;
    margin: 8px 0;
    font-weight: 500;
}
.parse-fields {
    width: 100%;
    border-collapse: collapse;
    margin: 8px 0;
    font-size: 0.9em;
}
.parse-fields th {
    text-align: left;
    padding: 8px 12px;
    background: #f0f2f5;
    border-bottom: 2px solid #e0e0e0;
    font-weight: 600;
    color: #555;
}
.parse-fields td {
    padding: 8px 12px;
    border-bottom: 1px solid #f0f0f0;
    font-family: monospace;
    font-size: 0.92em;
    word-break: break-all;
}
.parse-fields .val-string { color: #2563eb; }
.parse-fields .val-number { color: #16a34a; }
.parse-fields .val-boolean { color: #ea580c; }
.parse-fields .val-null { color: #999; }
.parse-fields .val-other { color: #666; }
.parse-empty {
    color: #999;
    text-align: center;
    padding: 24px;
    font-size: 0.95em;
}
</style>

<nav class="breadcrumb">
    <a href="/public-api">🏠 首页</a>
    <span class="sep">▸</span>
    <a href="/public-api/category/<?= urlencode($category) ?>"><?= $ecat ?></a>
    <span class="sep">▸</span>
    <span class="current"><?= $ename ?></span>
</nav>

<div class="overview-card">
    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div style="flex: 1;">
            <h2 style="font-size: 1.8em; margin-bottom: 8px;"><?= $ename ?></h2>
            <p style="color: #666; margin-bottom: 15px; font-size: 1.05em;"><?= $edesc ?></p>
        </div>
        <div style="flex-shrink: 0;">
            <?php if ($t === 'json'): ?>
            <span class="tag" style="background: #d4edda; color: #155724; font-size: 0.9em;">json</span>
            <?php elseif ($t === 'image'): ?>
            <span class="tag" style="background: #fff3cd; color: #856404; font-size: 0.9em;">image</span>
            <?php else: ?>
            <span class="tag" style="background: #cce5ff; color: #004085; font-size: 0.9em;"><?= Template::escape($t) ?></span>
            <?php endif; ?>
            <?php if ($api['cors']): ?>
            <span class="tag" style="background: #d4edda; color: #155724; font-size: 0.9em;">CORS ✓</span>
            <?php else: ?>
            <span class="tag" style="background: #f8d7da; color: #721c24; font-size: 0.9em;">CORS ✗</span>
            <?php endif; ?>
        </div>
    </div>
    <div style="background: #f0f2f5; padding: 14px 18px; border-radius: 8px; margin-bottom: 15px;">
        <code style="word-break: break-all; font-size: 0.95em;"><?= $eurl ?></code>
    </div>
    <a href="<?= $eurl ?>" target="_blank" rel="noopener" class="btn btn-sm" style="background: #6c757d;">访问官网 →</a>
</div>

<div class="overview-card">
    <h3 style="margin-bottom: 16px; font-size: 1.3em;">📋 功能介绍</h3>
    <div class="feature-grid">
        <?php if ($eusage): ?>
        <div class="feature-card">
            <h4>📖 用途说明</h4>
            <p><?= $eusage ?></p>
        </div>
        <?php endif; ?>
        <?php if (!empty($api['parameters'])): ?>
        <div class="feature-card">
            <h4>⚙️ 参数说明</h4>
            <table>
                <thead>
                    <tr><th>参数</th><th>说明</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($api['parameters'] as $param): ?>
                    <tr>
                        <td style="color: <?= $pc ?>;"><?= Template::escape($param) ?></td>
                        <td><?= Template::escape($param) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        <?php if ($eresp): ?>
        <div class="feature-card">
            <h4>📦 响应格式</h4>
            <p><?= $eresp ?></p>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="overview-card">
    <h3 style="margin-bottom: 16px; font-size: 1.3em;">💻 代码示例</h3>
    <div class="tab-bar">
        <button class="tab-btn active" onclick="switchTab(this,'curl')">cURL</button>
        <button class="tab-btn" onclick="switchTab(this,'php')">PHP</button>
        <button class="tab-btn" onclick="switchTab(this,'python')">Python</button>
        <button class="tab-btn" onclick="switchTab(this,'javascript')">JavaScript</button>
    </div>
    <div class="code-block">
        <span class="copy-tag" onclick="copyCode(this)" id="copyBtn">复制代码</span>
        <pre id="code-curl" class="code-content" style="margin: 0; color: #d4d4d4; font-size: 0.9em; line-height: 1.6; overflow-x: auto;">curl -s <?= $eru ?></pre>
        <pre id="code-php" class="code-content" style="margin: 0; color: #d4d4d4; font-size: 0.9em; line-height: 1.6; overflow-x: auto; display: none;">$response = file_get_contents('<?= $eru ?>');
$data = json_decode($response, true);
print_r($data);</pre>
        <pre id="code-python" class="code-content" style="margin: 0; color: #d4d4d4; font-size: 0.9em; line-height: 1.6; overflow-x: auto; display: none;">import requests
response = requests.get('<?= $eru ?>')
data = response.json()
print(data)</pre>
        <pre id="code-javascript" class="code-content" style="margin: 0; color: #d4d4d4; font-size: 0.9em; line-height: 1.6; overflow-x: auto; display: none;">fetch('<?= $eru ?>')
    .then(response => response.json())
    .then(data => console.log(data))
    .catch(error => console.error('Error:', error));</pre>
    </div>
</div>

<div class="overview-card">
    <h3 style="margin-bottom: 20px; font-size: 1.3em;">🧪 一键测试</h3>
    <div style="margin-bottom: 15px;">
        <label style="display: block; margin-bottom: 6px; font-weight: 500; font-size: 0.95em;">请求 URL</label>
        <input type="text" id="testUrl" value="<?= $eru ?>" style="width: 100%; padding: 12px 16px; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 0.95em; outline: none; background: #f5f7fa; font-family: monospace; box-sizing: border-box; transition: var(--transition);" onfocus="this.style.borderColor='<?= $pc ?>'" onblur="this.style.borderColor='#e0e0e0'">
    </div>
    <button class="test-btn" onclick="testApi()" id="testBtn">
        <span id="testBtnText">发送请求</span>
        <span class="spinner" id="testBtnSpinner" style="display: none;"></span>
    </button>
    <div id="testResult" style="display: none; margin-top: 24px;">
        <div class="response-tabs">
            <button class="response-tab active" onclick="switchResponseTab(this,'raw')">原始响应</button>
            <button class="response-tab" onclick="switchResponseTab(this,'parsed')">智能解析</button>
        </div>

        <div id="responseRaw">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <strong style="font-size: 0.95em;">响应结果</strong>
                    <span id="statusCode" class="tag"></span>
                </div>
                <button class="btn btn-sm" style="background: #6c757d;" onclick="toggleHeaders()">响应头</button>
            </div>
            <div id="responseBody" style="background: #1e1e1e; color: #d4d4d4; padding: 16px; border-radius: 8px; overflow-x: auto; max-height: 500px; overflow-y: auto;">
                <pre id="responsePre" style="margin: 0; font-size: 0.9em; line-height: 1.5; white-space: pre-wrap; word-break: break-all;"></pre>
            </div>
            <div id="responseHeaders" style="display: none; margin-top: 10px; background: #f0f2f5; padding: 14px 18px; border-radius: 8px; overflow-x: auto;">
                <pre id="headersPre" style="margin: 0; font-size: 0.85em; line-height: 1.5; white-space: pre-wrap; word-break: break-all; color: #555;"></pre>
            </div>
            <div id="testError" style="display: none; margin-top: 10px; padding: 12px 16px; background: #f8d7da; color: #721c24; border-radius: 8px;"></div>
        </div>

        <div id="responseParsed" style="display: none;">
            <div id="parseResult" style="padding: 16px; background: #f8f9fc; border-radius: 8px; min-height: 80px;"></div>
        </div>
    </div>
</div>

<script>
var currentLang = 'curl';
var currentResponseTab = 'raw';
var lastResponseText = '';
var lastHttpCode = 0;
var lastResponseTime = 0;

function switchTab(tab, lang) {
    document.querySelectorAll('.code-content').forEach(function(c) { c.style.display = 'none'; });
    document.querySelectorAll('.tab-btn').forEach(function(t) { t.classList.remove('active'); });
    document.getElementById('code-' + lang).style.display = 'block';
    tab.classList.add('active');
    currentLang = lang;
    document.getElementById('copyBtn').setAttribute('data-code', document.getElementById('code-' + lang).textContent);
}

function copyCode(el) {
    var code = el.getAttribute('data-code');
    if (!code) code = document.getElementById('code-' + currentLang).textContent;
    if (navigator.clipboard) {
        navigator.clipboard.writeText(code).then(function() {
            var orig = el.textContent;
            el.textContent = '已复制';
            el.setAttribute('copied', '');
            setTimeout(function() { el.textContent = orig; el.removeAttribute('copied'); }, 1500);
        });
    } else {
        var ta = document.createElement('textarea');
        ta.value = code;
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        document.body.removeChild(ta);
        var orig = el.textContent;
        el.textContent = '已复制';
        el.setAttribute('copied', '');
        setTimeout(function() { el.textContent = orig; el.removeAttribute('copied'); }, 1500);
    }
}

function testApi() {
    var btn = document.getElementById('testBtn');
    var btnText = document.getElementById('testBtnText');
    var spinner = document.getElementById('testBtnSpinner');
    var result = document.getElementById('testResult');
    var pre = document.getElementById('responsePre');
    var headersPre = document.getElementById('headersPre');
    var statusCode = document.getElementById('statusCode');
    var error = document.getElementById('testError');
    var url = document.getElementById('testUrl').value.trim();
    if (!url) { error.textContent = '请输入请求 URL'; error.style.display = 'block'; return; }
    btn.disabled = true;
    btnText.textContent = '请求中';
    spinner.style.display = 'inline-block';
    result.style.display = 'none';
    error.style.display = 'none';
    statusCode.textContent = '';
    var startTime = Date.now();
    var xhr = new XMLHttpRequest();
    xhr.open('GET', '/public-api/proxy?url=' + encodeURIComponent(url), true);
    xhr.onload = function() {
        btn.disabled = false;
        btnText.textContent = '发送请求';
        spinner.style.display = 'none';
        result.style.display = 'block';
        var ok = xhr.status >= 200 && xhr.status < 300;
        statusCode.textContent = 'HTTP ' + xhr.status;
        statusCode.style.background = ok ? '#d4edda' : '#f8d7da';
        statusCode.style.color = ok ? '#155724' : '#721c24';
        if (ok) {
            try { pre.textContent = JSON.stringify(JSON.parse(xhr.responseText), null, 2); }
            catch(e) { pre.textContent = xhr.responseText; }
        } else {
            pre.textContent = xhr.responseText || '无响应内容';
        }
        lastHttpCode = xhr.status;
        lastResponseTime = Date.now() - startTime;
        lastResponseText = xhr.responseText;
        headersPre.textContent = xhr.getAllResponseHeaders() || '(无响应头)';
        document.getElementById('responseHeaders').style.display = 'none';
        renderParseResult(lastResponseText, lastHttpCode, lastResponseTime);
        switchResponseTab(document.querySelector('.response-tab.active') || document.querySelector('.response-tab'), 'raw');
    };
    xhr.onerror = function() {
        btn.disabled = false;
        btnText.textContent = '发送请求';
        spinner.style.display = 'none';
        result.style.display = 'block';
        error.textContent = '网络错误，无法发送请求';
        error.style.display = 'block';
    };
    xhr.send();
}

function toggleHeaders() {
    var el = document.getElementById('responseHeaders');
    el.style.display = el.style.display === 'none' ? 'block' : 'none';
}

function switchResponseTab(tab, name) {
    document.querySelectorAll('.response-tab').forEach(function(t) { t.classList.remove('active'); });
    tab.classList.add('active');
    currentResponseTab = name;
    document.getElementById('responseRaw').style.display = name === 'raw' ? 'block' : 'none';
    document.getElementById('responseParsed').style.display = name === 'parsed' ? 'block' : 'none';
    if (name === 'parsed' && lastResponseText) {
        renderParseResult(lastResponseText, lastHttpCode, lastResponseTime);
    }
}

function renderParseResult(jsonText, httpCode, responseTime) {
    var container = document.getElementById('parseResult');
    var parsed = parseResponse(jsonText, httpCode, responseTime);
    if (!parsed || !parsed.hasContent) {
        container.innerHTML = '<div class="parse-empty">暂无可解析的内容</div>';
        return;
    }
    var html = '';
    if (parsed.errorMsg) {
        html += '<div class="parse-error">⚠️ ' + escapeHtml(parsed.errorMsg) + '</div>';
    }
    if (parsed.imageUrl) {
        html += '<div><img src="' + escapeHtml(parsed.imageUrl) + '" class="parse-image" alt="响应图片" onerror="this.parentElement.innerHTML=\'<div class=parse-empty>图片加载失败</div>\'"></div>';
    }
    if (parsed.textContent) {
        if (parsed.textLabel) {
            html += '<div style="font-size:0.85em;color:#999;margin-bottom:4px;">' + escapeHtml(parsed.textLabel) + '</div>';
        }
        html += '<div class="parse-text">' + escapeHtml(parsed.textContent) + '</div>';
    }
    if (parsed.fields && parsed.fields.length > 0) {
        html += '<table class="parse-fields"><thead><tr><th>字段</th><th>值</th></tr></thead><tbody>';
        for (var i = 0; i < parsed.fields.length; i++) {
            var f = parsed.fields[i];
            var cls = 'val-other';
            if (f.type === 'string') cls = 'val-string';
            else if (f.type === 'number') cls = 'val-number';
            else if (f.type === 'boolean') cls = 'val-boolean';
            else if (f.type === 'null') cls = 'val-null';
            html += '<tr><td style="font-weight:600;">' + escapeHtml(f.key) + '</td><td class="' + cls + '">' + escapeHtml(f.value) + '</td></tr>';
        }
        html += '</tbody></table>';
    }
    if (parsed.arrays && parsed.arrays.length > 0) {
        for (var i = 0; i < parsed.arrays.length; i++) {
            var arr = parsed.arrays[i];
            html += '<div style="margin-top:12px;border:1px solid #e0e0e0;border-radius:8px;overflow:hidden;">';
            html += '<div onclick="var p=this.nextElementSibling;p.style.display=p.style.display==\'none\'?\'block\':\'none\'" style="padding:10px 14px;background:#f0f2f5;cursor:pointer;font-weight:500;font-size:0.9em;display:flex;justify-content:space-between;align-items:center;">';
            html += '<span>' + escapeHtml(arr.key) + ' <span style="color:#999;font-weight:400;">(Array[' + arr.count + '])</span></span>';
            html += '<span style="font-size:0.8em;color:#999;">展开/折叠</span>';
            html += '</div>';
            html += '<div style="padding:12px 14px;display:none;">';
            for (var j = 0; j < arr.items.length; j++) {
                html += '<div style="padding:4px 0;font-family:monospace;font-size:0.85em;word-break:break-all;">' + escapeHtml(arr.items[j]) + '</div>';
            }
            if (arr.count > arr.items.length) {
                html += '<div style="padding:4px 0;color:#999;font-size:0.85em;">... 还有 ' + (arr.count - arr.items.length) + ' 项</div>';
            }
            html += '</div></div>';
        }
    }
    container.innerHTML = html;
}

function escapeHtml(str) {
    var d = document.createElement('div');
    d.textContent = str;
    return d.innerHTML;
}

function parseResponse(jsonText, httpCode, responseTime) {
    var data;
    try { data = JSON.parse(jsonText); } catch(e) { return null; }
    var result = {
        imageUrl: null,
        textContent: null,
        textLabel: null,
        errorMsg: null,
        fields: [],
        arrays: [],
        httpCode: httpCode || 0,
        responseTime: responseTime || 0,
        hasContent: false
    };
    result.imageUrl = findImageUrl(data);
    var tc = findTextContent(data);
    if (tc) {
        result.textContent = tc.text;
        result.textLabel = tc.label;
    }
    result.errorMsg = findError(data, httpCode);
    result.fields = extractFields(data, result);
    result.arrays = findArrays(data);
    result.hasContent = result.imageUrl || result.textContent || result.errorMsg || result.fields.length > 0 || result.arrays.length > 0;
    return result;
}

function findImageUrl(obj) {
    if (!obj || typeof obj !== 'object') return null;
    var imgExt = /\.(jpg|jpeg|png|gif|webp)(\?.*)?$/i;
    var imgKeyPattern = /image|icon|photo|avatar|thumb|url|picture|logo|sprite|thumbnail/i;
    var queue = [obj];
    var visited = new WeakSet();
    while (queue.length > 0) {
        var item = queue.shift();
        if (!item || typeof item !== 'object') continue;
        if (visited.has(item)) continue;
        visited.add(item);
        if (Array.isArray(item)) {
            for (var i = 0; i < item.length; i++) queue.push(item[i]);
            continue;
        }
        for (var key in item) {
            if (!Object.prototype.hasOwnProperty.call(item, key)) continue;
            var val = item[key];
            if (typeof val === 'string') {
                if (imgExt.test(val) && (val.indexOf('http://') === 0 || val.indexOf('https://') === 0)) {
                    return val;
                }
                if (imgKeyPattern.test(key) && val.length > 4) {
                    return val;
                }
            } else if (typeof val === 'object') {
                queue.push(val);
            }
        }
    }
    return null;
}

function findTextContent(obj) {
    if (!obj || typeof obj !== 'object') return null;
    var textKeys = ['joke', 'quote', 'fact', 'content', 'setup', 'punchline', 'text', 'title', 'message', 'value', 'result', 'advice', 'joke_text', 'quote_text', 'fact_text', 'body', 'data', 'description', 'sentence', 'detail', 'info'];
    var queue = [obj];
    var visited = new WeakSet();
    while (queue.length > 0) {
        var item = queue.shift();
        if (!item || typeof item !== 'object') continue;
        if (visited.has(item)) continue;
        visited.add(item);
        if (Array.isArray(item)) {
            for (var i = 0; i < item.length; i++) queue.push(item[i]);
            continue;
        }
        if (item.setup && item.punchline && typeof item.setup === 'string' && typeof item.punchline === 'string') {
            return { text: item.setup + '\n' + item.punchline, label: '笑话' };
        }
        if (item.joke && typeof item.joke === 'string') {
            return { text: item.joke, label: '笑话' };
        }
        if (item.quote && typeof item.quote === 'string') {
            return { text: item.quote, label: '名言' };
        }
        if (item.fact && typeof item.fact === 'string') {
            return { text: item.fact, label: '事实' };
        }
        for (var key in item) {
            if (!Object.prototype.hasOwnProperty.call(item, key)) continue;
            var val = item[key];
            var lower = key.toLowerCase();
            if (typeof val === 'string' && textKeys.indexOf(lower) !== -1 && val.length > 3 && val.length < 5000) {
                var label = '';
                if (lower === 'joke' || lower === 'joke_text') label = '笑话';
                else if (lower === 'quote' || lower === 'quote_text') label = '名言';
                else if (lower === 'fact' || lower === 'fact_text') label = '事实';
                else if (lower === 'setup' || lower === 'punchline') label = '笑话';
                else if (lower === 'content') label = '内容';
                else if (lower === 'advice') label = '建议';
                else if (lower === 'message' || lower === 'value' || lower === 'result') label = '信息';
                else if (lower === 'text') label = '文本';
                else if (lower === 'title') label = '标题';
                else if (lower === 'description') label = '描述';
                return { text: val, label: label };
            }
            if (typeof val === 'object') {
                queue.push(val);
            }
        }
    }
    return null;
}

function findError(obj, httpCode) {
    if (!obj || typeof obj !== 'object') return null;
    if (obj.error) {
        if (typeof obj.error === 'string') return obj.error;
        if (typeof obj.error === 'object' && obj.error.message) return obj.error.message;
        if (typeof obj.error === 'object' && obj.error.msg) return obj.error.msg;
    }
    if (obj.errors && Array.isArray(obj.errors) && obj.errors.length > 0) {
        if (typeof obj.errors[0] === 'string') return obj.errors.join('; ');
        if (typeof obj.errors[0] === 'object' && obj.errors[0].message) return obj.errors[0].message;
    }
    if (obj.status === 'fail' || obj.status === 'error' || obj.status === 'FAIL' || obj.status === 'ERROR') {
        if (obj.message) return obj.message;
        if (obj.msg) return obj.msg;
        return 'Status: ' + obj.status;
    }
    if (obj.success === false || obj.ok === false) {
        if (obj.message) return obj.message;
        if (obj.reason) return obj.reason;
        return 'Request failed';
    }
    if (obj.code && (obj.code >= 400 || obj.code < 0)) {
        return 'Error code: ' + obj.code + (obj.message ? ' - ' + obj.message : '');
    }
    if (obj.message && typeof obj.message === 'string') {
        if (httpCode >= 400) return obj.message;
    }
    var msgKeys = ['error_message', 'err_msg', 'errorMsg', 'fail', 'fault', 'err'];
    for (var i = 0; i < msgKeys.length; i++) {
        if (obj[msgKeys[i]]) {
            if (typeof obj[msgKeys[i]] === 'string') return obj[msgKeys[i]];
        }
    }
    return null;
}

function extractFields(obj, parseResult) {
    if (!obj || typeof obj !== 'object' || Array.isArray(obj)) return [];
    var result = [];
    var skipKeys = [];
    if (parseResult && parseResult.imageUrl) {
        for (var k in obj) {
            if (Object.prototype.hasOwnProperty.call(obj, k) && typeof obj[k] === 'string') {
                if (obj[k].toLowerCase() === parseResult.imageUrl.toLowerCase()) {
                    skipKeys.push(k);
                }
            }
        }
    }
    if (parseResult && parseResult.textContent) {
        for (var k2 in obj) {
            if (Object.prototype.hasOwnProperty.call(obj, k2) && typeof obj[k2] === 'string') {
                if (obj[k2] === parseResult.textContent) {
                    skipKeys.push(k2);
                }
            }
        }
    }
    for (var key in obj) {
        if (!Object.prototype.hasOwnProperty.call(obj, key)) continue;
        if (skipKeys.indexOf(key) !== -1) continue;
        var val = obj[key];
        var display = '';
        var type = 'other';
        if (val === null || val === undefined) {
            display = 'null';
            type = 'null';
        } else if (typeof val === 'string') {
            display = val.length > 200 ? val.substring(0, 200) + '...' : val;
            type = 'string';
        } else if (typeof val === 'number') {
            display = String(val);
            type = 'number';
        } else if (typeof val === 'boolean') {
            display = val ? 'true' : 'false';
            type = 'boolean';
        } else if (Array.isArray(val)) {
            display = 'Array(' + val.length + ')';
            type = 'array';
        } else if (typeof val === 'object') {
            display = '{ ... }';
            type = 'object';
        } else {
            display = String(val);
            type = 'other';
        }
        result.push({ key: key, value: display, type: type });
    }
    return result;
}

function findArrays(obj) {
    if (!obj || typeof obj !== 'object' || Array.isArray(obj)) return [];
    var result = [];
    for (var key in obj) {
        if (!Object.prototype.hasOwnProperty.call(obj, key)) continue;
        var val = obj[key];
        if (Array.isArray(val) && val.length > 0) {
            var items = [];
            var count = val.length;
            var maxItems = Math.min(3, count);
            for (var i = 0; i < maxItems; i++) {
                var item = val[i];
                if (typeof item === 'object' && item !== null && !Array.isArray(item)) {
                    var summary = '{ ';
                    var keys = Object.keys(item);
                    var maxKeys = Math.min(3, keys.length);
                    for (var j = 0; j < maxKeys; j++) {
                        if (j > 0) summary += ', ';
                        var iv = item[keys[j]];
                        summary += keys[j] + ': ';
                        if (typeof iv === 'string') summary += '"' + (iv.length > 30 ? iv.substring(0, 30) + '...' : iv) + '"';
                        else if (typeof iv === 'number' || typeof iv === 'boolean') summary += iv;
                        else summary += typeof iv;
                    }
                    if (keys.length > 3) summary += ', ...';
                    summary += ' }';
                    items.push(summary);
                } else if (typeof item === 'string') {
                    items.push(item.length > 60 ? item.substring(0, 60) + '...' : item);
                } else if (item === null) {
                    items.push('null');
                } else {
                    items.push(String(item));
                }
            }
            result.push({ key: key, items: items, count: count });
        }
    }
    return result;
}

document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('copyBtn').setAttribute('data-code', document.getElementById('code-curl').textContent);
});
</script>
