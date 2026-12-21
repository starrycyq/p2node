<?php

if (!defined('ROOT_DIR')) define('ROOT_DIR', dirname(__DIR__, 2));
if (!defined('APP_DIR')) define('APP_DIR', ROOT_DIR . '/app');
if (!defined('DATA_DIR')) define('DATA_DIR', ROOT_DIR . '/data');
if (!defined('WWW_DIR')) define('WWW_DIR', ROOT_DIR . '/www');

class Router
{
    private static $routes = [];
    private static $middlewares = [];

    public static function get($path, $handler)
    {
        self::$routes['GET'][$path] = $handler;
    }

    public static function post($path, $handler)
    {
        self::$routes['POST'][$path] = $handler;
    }

    public static function put($path, $handler)
    {
        self::$routes['PUT'][$path] = $handler;
    }

    public static function delete($path, $handler)
    {
        self::$routes['DELETE'][$path] = $handler;
    }

    public static function any($path, $handler)
    {
        foreach (['GET', 'POST', 'PUT', 'DELETE', 'PATCH'] as $m) {
            self::$routes[$m][$path] = $handler;
        }
    }

    public static function match(array $methods, $path, $handler)
    {
        foreach ($methods as $m) {
            self::$routes[strtoupper($m)][$path] = $handler;
        }
    }

    public static function middleware($pattern, $handler)
    {
        self::$middlewares[] = ['pattern' => $pattern, 'handler' => $handler];
    }

    public static function dispatch()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $method = $_SERVER['REQUEST_METHOD'];

        try {
            foreach (self::$middlewares as $middleware) {
                if (preg_match('#^' . $middleware['pattern'] . '#', $uri)) {
                    $result = call_user_func($middleware['handler']);
                    if ($result === false) return;
                }
            }

            foreach (self::$routes[$method] ?? [] as $path => $handler) {
                if (preg_match('#^' . $path . '$#', $uri, $matches)) {
                    array_shift($matches);
                    return call_user_func_array($handler, $matches);
                }
            }

            http_response_code(404);
            Template::render('404', ['title' => '页面未找到']);
        } catch (Throwable $e) {
            // 兜底：避免模块 bug 暴露栈到外网
            Logger::error('Router exception: ' . $e->getMessage(), [
                'uri' => $_SERVER['REQUEST_URI'] ?? '',
                'file' => $e->getFile() . ':' . $e->getLine(),
            ]);

            // API 请求返回 JSON
            if (str_starts_with($uri, '/api/')) {
                http_response_code(500);
                header('Content-Type: application/json');
                echo json_encode([
                    'error' => '服务器内部错误',
                    'message' => Config::get('site.debug', false) ? $e->getMessage() : '请稍后重试',
                ]);
                return;
            }

            http_response_code(500);
            if (Config::get('site.debug', false)) {
                echo '<h1>服务器错误</h1><pre>' . htmlspecialchars($e->getMessage() . "\n" . $e->getTraceAsString()) . '</pre>';
            } else {
                Template::render('500', ['title' => '服务器错误']);
            }
        }
    }

    public static function redirect($url, $code = 302)
    {
        header('Location: ' . $url, true, $code);
        exit;
    }
}

class ModuleManager
{
    private static $modules = [];
    private static $loaded = false;

    public static function discover()
    {
        if (self::$loaded) return;
        self::$loaded = true;

        $modulesDir = APP_DIR . '/modules';
        if (!is_dir($modulesDir)) return;

        // 文件级缓存：避免每请求 scandir 递归 15+ 目录
        $cacheFile = DATA_DIR . '/cache/modules.php';
        $cacheDir = dirname($cacheFile);
        if (!is_dir($cacheDir)) mkdir($cacheDir, 0755, true);

        $cacheFresh = is_file($cacheFile)
            && filemtime($cacheFile) >= self::dirMtime($modulesDir);

        if ($cacheFresh) {
            self::$modules = include $cacheFile;
            return;
        }

        self::scanDir($modulesDir);

        file_put_contents(
            $cacheFile,
            '<?php // 自动生成的模块元数据缓存，删除即可重建' . PHP_EOL
            . 'return ' . var_export(self::$modules, true) . ';'
        );
    }

    // 取目录树下最新 mtime（用于判断缓存是否过期）
    private static function dirMtime($dir)
    {
        $latest = filemtime($dir);
        foreach (scandir($dir) as $name) {
            if ($name[0] === '.') continue;
            $path = "$dir/$name";
            if (is_dir($path)) {
                $latest = max($latest, self::dirMtime($path));
            } else {
                $latest = max($latest, filemtime($path));
            }
        }
        return $latest;
    }

    private static function scanDir($dir)
    {
        foreach (scandir($dir) as $name) {
            if ($name[0] === '.') continue;
            $path = "$dir/$name";
            $metaFile = "$path/module.json";
            if (file_exists($metaFile)) {
                $meta = json_decode(file_get_contents($metaFile), true);
                if ($meta) {
                    $meta['_path'] = $path;
                    self::$modules[$meta['name'] ?? $name] = $meta;
                }
            } elseif (is_dir($path)) {
                self::scanDir($path);
            }
        }
    }

    // 清除模块缓存（后台修改模块时调用）
    public static function clearCache()
    {
        $cacheFile = DATA_DIR . '/cache/modules.php';
        if (is_file($cacheFile)) unlink($cacheFile);
        self::$modules = [];
        self::$loaded = false;
    }

    public static function loadAll()
    {
        self::discover();
        $enabled = Config::get('modules', []);

        foreach (self::$modules as $name => $meta) {
            if (isset($meta['core']) && $meta['core']) {
                self::load($name);
                continue;
            }
            if (isset($enabled[$name]['enabled']) && $enabled[$name]['enabled']) {
                self::load($name);
            }
        }
    }

    // 检查模块依赖是否满足(用于后台模块管理页面显示状态)
    public static function checkDependencies($name)
    {
        self::discover();
        $meta = self::$modules[$name] ?? null;
        if (!$meta) return [];
        $missing = [];
        foreach ($meta['dependencies'] ?? [] as $dep) {
            if (!isset(self::$modules[$dep])) {
                $missing[] = $dep;
            }
        }
        return $missing;
    }

    public static function load($name)
    {
        self::discover();
        $meta = self::$modules[$name] ?? null;
        if (!$meta) return;

        // 检查模块依赖(module.json 的 dependencies 字段)
        $deps = $meta['dependencies'] ?? [];
        foreach ($deps as $dep) {
            if (!isset(self::$modules[$dep])) {
                Logger::error("Module '{$name}' load skipped: missing dependency '{$dep}'");
                return;
            }
        }

        $basePath = $meta['_path'] ?? (APP_DIR . "/modules/$name");
        $routesFile = "$basePath/routes.php";
        if (file_exists($routesFile)) {
            require_once $routesFile;
        }
    }

    public static function get($name)
    {
        self::discover();
        return self::$modules[$name] ?? null;
    }

    public static function all()
    {
        self::discover();
        return self::$modules;
    }

    public static function getEnabled()
    {
        self::discover();
        $config = Config::get('modules', []);
        $result = [];
        foreach (self::$modules as $name => $meta) {
            if (isset($meta['core']) && $meta['core']) {
                $result[$name] = $meta;
            } elseif (isset($config[$name]['enabled']) && $config[$name]['enabled']) {
                $result[$name] = $meta;
            }
        }
        return $result;
    }

    public static function enable($name)
    {
        Config::set("modules.$name.enabled", true);
        Config::save();
        self::clearCache();
    }

    public static function disable($name)
    {
        Config::set("modules.$name.enabled", false);
        Config::save();
        self::clearCache();
    }

    public static function getNavModules()
    {
        self::discover();
        $config = Config::get('modules', []);
        $result = [];
        foreach (self::$modules as $name => $meta) {
            if (isset($meta['core']) && $meta['core']) continue;
            if (!isset($meta['nav_order'])) continue;
            $isEnabled = $config[$name]['enabled'] ?? false;
            if ($isEnabled || $meta['nav_order'] === 0) {
                $result[$name] = $meta;
            }
        }
        uasort($result, fn($a, $b) => ($a['nav_order'] ?? 99) - ($b['nav_order'] ?? 99));
        return $result;
    }
}

class Template
{
    private static $layout = 'layout';
    private static $commonData = null;

    public static function setLayout($layout)
    {
        self::$layout = $layout;
    }

    public static function getLayout()
    {
        return self::$layout;
    }

    // 请求级缓存：site/theme/modules/navModules 在一次请求里不变
    private static function commonData()
    {
        if (self::$commonData === null) {
            self::$commonData = [
                'site' => Config::get('site'),
                'theme' => Config::get('theme'),
                'modules' => Config::get('modules'),
                'navModules' => ModuleManager::getNavModules(),
            ];
        }
        return self::$commonData;
    }

    public static function render($template, $data = [])
    {
        $data = array_merge(self::commonData(), $data);

        $templateFile = self::findTemplate($template);

        if (!$templateFile || !file_exists($templateFile)) {
            $templateFile = self::findTemplate('404');
        }

        ob_start();
        (function ($__data, $__templateFile) {
            extract($__data);
            include $__templateFile;
        })($data, $templateFile);
        $__templateOutput = ob_get_clean();

        if (self::$layout && $template !== 'layout') {
            $layoutFile = self::findTemplate(self::$layout);
            extract($data);
            $content = $__templateOutput;
            include $layoutFile;
        }
    }

    private static function findTemplate($template)
    {
        $parts = explode('/', $template);
        $moduleName = $parts[0] ?? '';
        $subPath = implode('/', array_slice($parts, 1));

        if ($moduleName && $subPath) {
            $meta = ModuleManager::get($moduleName);
            if ($meta && isset($meta['_path'])) {
                $path = $meta['_path'] . '/templates/' . $subPath . '.php';
                if (file_exists($path)) return $path;
            }
            $path = APP_DIR . "/modules/$moduleName/templates/$subPath.php";
            if (file_exists($path)) return $path;
            $path = APP_DIR . "/modules/_core/$moduleName/templates/$subPath.php";
            if (file_exists($path)) return $path;
        }

        $themeName = Config::get('theme.name', 'default');
        $path = APP_DIR . "/themes/$themeName/templates/{$template}.php";
        if (file_exists($path)) return $path;

        $path = APP_DIR . "/templates/default/{$template}.php";
        if (file_exists($path)) return $path;

        if ($moduleName && !$subPath) {
            $meta = ModuleManager::get($moduleName);
            if ($meta && isset($meta['_path'])) {
                $path = $meta['_path'] . "/templates/{$moduleName}.php";
                if (file_exists($path)) return $path;
                $path = $meta['_path'] . '/templates/layout.php';
                if (file_exists($path)) return $path;
            }
        }

        return null;
    }

    public static function partial($name, $data = [])
    {
        $themeName = Config::get('theme.name', 'default');
        $partialFile = APP_DIR . "/themes/$themeName/partials/{$name}.php";
        if (!file_exists($partialFile)) {
            $partialFile = APP_DIR . "/templates/default/partials/{$name}.php";
        }
        if (file_exists($partialFile)) {
            (function ($__data, $__partialFile) {
                extract($__data);
                include $__partialFile;
            })($data, $partialFile);
        }
    }

    public static function escape($str)
    {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }

    public static function excerpt($text, $length = 150)
    {
        $text = preg_replace('/!\[([^\]]*)\]\([^)]+\)/', '$1', $text);
        $text = preg_replace('/\[([^\]]+)\]\([^)]+\)/', '$1', $text);
        $text = preg_replace('/[#*`>\[\]]/', '', $text);
        $text = preg_replace('/^---+$/m', '', $text);
        $text = preg_replace('/<\/?[^>]+>/', '', $text);
        $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
        $text = trim(preg_replace('/\s+/', ' ', $text));
        return mb_substr($text, 0, $length);
    }

    public static function markdown($text)
    {
        // 统一换行符为 \n
        $text = str_replace("\r\n", "\n", $text);
        $text = str_replace("\r", "\n", $text);
        // 先清除 HTML 标签（防 XSS），但保留 markdown 语法字符
        $text = strip_tags($text);
        // 转义 HTML 实体（处理 & 等特殊字符）
        $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');

        // 图片
        $text = preg_replace('/!\[([^\]]*)\]\(([^)]+)\)/', '<img src="$2" alt="$1" style="max-width:100%;border-radius:8px;margin:16px 0;">', $text);

        // 链接
        $text = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2" target="_blank" rel="nofollow">$1</a>', $text);
        // 协议白名单:只允许 http/https,拦截 javascript:/data: 等(大小写不敏感)
        $text = preg_replace('/href="(?!https?:\/\/)[^"]*"/i', 'href="#"', $text);

        // 标题
        $text = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $text);
        $text = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $text);
        $text = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $text);

        // 粗体/斜体
        $text = preg_replace('/\*\*\*(.+?)\*\*\*/s', '<strong><em>$1</em></strong>', $text);
        $text = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $text);
        $text = preg_replace('/\*(.+?)\*/s', '<em>$1</em>', $text);

        // 行内代码
        $text = preg_replace('/`([^`]+)`/', '<code>$1</code>', $text);

        // 引用块
        $text = preg_replace('/^&gt; (.+)$/m', '<blockquote>$1</blockquote>', $text);

        // 列表项
        $text = preg_replace('/^- (.+)$/m', '<li>$1</li>', $text);

        // 分割线
        $text = preg_replace('/^---+/m', '<hr>', $text);

        // 段落处理：包裹列表，普通行加 <p>
        $lines = explode("\n", $text);
        $inList = false;
        $result = [];
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if (empty($trimmed)) {
                if ($inList) {
                    $result[] = '</ul>';
                    $inList = false;
                }
                continue;
            }
            if (str_starts_with($trimmed, '<li>')) {
                if (!$inList) {
                    $result[] = '<ul>';
                    $inList = true;
                }
                $result[] = $trimmed;
            } elseif (str_starts_with($trimmed, '<h') || str_starts_with($trimmed, '<blockquote') || str_starts_with($trimmed, '<hr') || str_starts_with($trimmed, '<img')) {
                if ($inList) {
                    $result[] = '</ul>';
                    $inList = false;
                }
                $result[] = $trimmed;
            } elseif (!str_starts_with($trimmed, '<')) {
                if ($inList) {
                    $result[] = '</ul>';
                    $inList = false;
                }
                $result[] = '<p>' . $trimmed . '</p>';
            } else {
                $result[] = $trimmed;
            }
        }
        if ($inList) {
            $result[] = '</ul>';
        }

        return implode("\n", $result);
    }

    public static function csrfField()
    {
        return '<input type="hidden" name="_csrf_token" value="' . self::escape(Session::csrfToken()) . '">';
    }
}

class Config
{
    private static $config = null;

    public static function load()
    {
        $file = DATA_DIR . '/config.json';
        if (file_exists($file)) {
            self::$config = json_decode(file_get_contents($file), true);
        } else {
            self::$config = self::defaults();
            self::save();
        }
    }

    public static function get($key = null, $default = null)
    {
        if (self::$config === null) self::load();

        if ($key === null) return self::$config;

        $keys = explode('.', $key);
        $value = self::$config;
        foreach ($keys as $k) {
            if (!isset($value[$k])) return $default;
            $value = $value[$k];
        }
        return $value;
    }

    public static function set($key, $value)
    {
        if (self::$config === null) self::load();

        $keys = explode('.', $key);
        $config = &self::$config;
        foreach ($keys as $i => $k) {
            if ($i === count($keys) - 1) {
                $config[$k] = $value;
            } else {
                if (!isset($config[$k])) $config[$k] = [];
                $config = &$config[$k];
            }
        }
    }

    public static function save()
    {
        $file = DATA_DIR . '/config.json';
        if (!is_dir(dirname($file))) {
            mkdir(dirname($file), 0755, true);
        }
        $content = json_encode(self::$config, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $tmpFile = $file . '.tmp.' . getmypid();
        if (file_put_contents($tmpFile, $content) !== false) {
            rename($tmpFile, $file);
        }
    }

    private static function defaults()
    {
        return [
            'site' => [
                'name' => 'P2Node',
                'description' => '个人服务器',
                'author' => '',
                'keywords' => '',
                'footer' => ''
            ],
            'modules' => [
                'home' => ['enabled' => true, 'title' => '首页'],
                'blog' => ['enabled' => true, 'title' => '博客'],
                'files' => ['enabled' => true, 'title' => '文件'],
                'about' => ['enabled' => true, 'title' => '关于']
            ],
            'theme' => [
                'name' => 'default',
                'primary_color' => '#6366f1',
                'layout' => 'sidebar'
            ],
            'admin' => [
                'password' => '',
                'installed' => false
            ],
            'api' => [
                'token' => bin2hex(random_bytes(32)),
                'enabled' => true
            ]
        ];
    }
}

class Session
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            if (PHP_SAPI !== 'cli') {
                session_set_cookie_params([
                    'lifetime' => 0,
                    'path' => '/',
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]);
                session_start();
            } else {
                // CLI(如自测脚本)中已产生输出,会话无 cookie 可发,抑制 warning
                @session_start();
            }
        }
    }

    public static function get($key, $default = null)
    {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function set($key, $value)
    {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function delete($key)
    {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function flash($key, $value)
    {
        self::set('_flash_' . $key, $value);
    }

    public static function getFlash($key, $default = null)
    {
        $value = self::get('_flash_' . $key, $default);
        self::delete('_flash_' . $key);
        return $value;
    }

    public static function csrfToken()
    {
        $token = self::get('_csrf_token');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            self::set('_csrf_token', $token);
        }
        return $token;
    }

    public static function validateCsrf()
    {
        $token = $_POST['_csrf_token'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
        $expected = self::get('_csrf_token', '');
        if (empty($expected) || !hash_equals($expected, $token)) {
            http_response_code(403);
            echo 'CSRF validation failed';
            exit;
        }
    }
}

class Request
{
    public static function input($key = null, $default = null)
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (strpos($contentType, 'application/json') !== false) {
                $data = json_decode(file_get_contents('php://input'), true) ?? [];
            } else {
                $data = $_POST;
            }
        } else {
            $data = $_GET;
        }
        if ($key === null) return $data;
        return $data[$key] ?? $default;
    }

    public static function post($key = null, $default = null)
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (strpos($contentType, 'application/json') !== false) {
            $data = json_decode(file_get_contents('php://input'), true) ?? [];
        } else {
            $data = $_POST;
        }
        if ($key === null) return $data;
        return $data[$key] ?? $default;
    }

    public static function get($key = null, $default = null)
    {
        if ($key === null) return $_GET;
        return $_GET[$key] ?? $default;
    }

    public static function file($key)
    {
        return $_FILES[$key] ?? null;
    }

    public static function isPost()
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    public static function isAjax()
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
    }

    public static function validateUpload($fileKey, $allowedTypes = null)
    {
        $file = $_FILES[$fileKey] ?? null;
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if ($allowedTypes === null) {
            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/webp',
                'image/svg+xml',
                'application/pdf',
                'text/plain',
                'application/zip',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ];
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime, $allowedTypes, true)) {
            return null;
        }

        return $file;
    }
}

class Response
{
    public static function json($data, $code = 200)
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function redirect($url, $code = 302)
    {
        header('Location: ' . $url, true, $code);
        exit;
    }

    public static function download($file, $name = null)
    {
        if (!file_exists($file)) {
            http_response_code(404);
            echo '文件不存在';
            exit;
        }

        $name = $name ?? basename($file);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }
}

class Database
{
    private static $pdo = null;
    private static $stmtCache = [];

    public static function conn()
    {
        if (self::$pdo !== null) return self::$pdo;
        if (!extension_loaded('pdo_sqlite')) {
            throw new RuntimeException('pdo_sqlite 扩展未启用，请在 php.ini 开启 extension=pdo_sqlite');
        }
        $dbFile = DATA_DIR . '/database.sqlite';
        self::$pdo = new PDO('sqlite:' . $dbFile);
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        self::$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        self::$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
        // SQLite 性能优化
        self::$pdo->exec('PRAGMA journal_mode = WAL');
        self::$pdo->exec('PRAGMA synchronous = NORMAL');
        self::$pdo->exec('PRAGMA foreign_keys = ON');
        return self::$pdo;
    }

    // 执行查询，返回 statement
    public static function query($sql, $params = [])
    {
        $pdo = self::conn();
        if (empty($params)) {
            return $pdo->query($sql);
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // 查询多行
    public static function all($sql, $params = [])
    {
        return self::query($sql, $params)->fetchAll();
    }

    // 查询单行
    public static function one($sql, $params = [])
    {
        return self::query($sql, $params)->fetch() ?: null;
    }

    // 查询单值
    public static function scalar($sql, $params = [])
    {
        $row = self::query($sql, $params)->fetch(PDO::FETCH_NUM);
        return $row[0] ?? null;
    }

    // 插入/更新/删除，返回受影响行数
    public static function execute($sql, $params = [])
    {
        return self::query($sql, $params)->rowCount();
    }

    // 插入并返回 lastInsertId
    public static function insert($sql, $params = [])
    {
        self::query($sql, $params);
        return self::conn()->lastInsertId();
    }

    // 事务
    public static function transaction(callable $fn)
    {
        $pdo = self::conn();
        $pdo->beginTransaction();
        try {
            $result = $fn();
            $pdo->commit();
            return $result;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

}

class Storage
{
    private static $jsonCache = []; // 请求级内存缓存

    public static function read($file)
    {
        $path = DATA_DIR . '/' . $file;
        if (!file_exists($path)) return null;
        return file_get_contents($path);
    }

    public static function write($file, $content)
    {
        $path = DATA_DIR . '/' . $file;
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        $tmpFile = $path . '.tmp.' . getmypid();
        if (file_put_contents($tmpFile, $content) !== false) {
            return rename($tmpFile, $path);
        }
        return false;
    }

    public static function json($file, $data = null)
    {
        $path = DATA_DIR . '/' . $file . '.json';
        if ($data === null) {
            if (isset(self::$jsonCache[$path])) {
                return self::$jsonCache[$path];
            }
            if (!file_exists($path)) return [];
            return self::$jsonCache[$path] = json_decode(file_get_contents($path), true) ?? [];
        }
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        $content = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $tmpFile = $path . '.tmp.' . getmypid();
        if (file_put_contents($tmpFile, $content) !== false) {
            rename($tmpFile, $path);
        }
        self::$jsonCache[$path] = $data;
        return true;
    }

    public static function delete($file)
    {
        $path = DATA_DIR . '/' . $file;
        unset(self::$jsonCache[$path . '.json']);
        if (file_exists($path)) {
            return unlink($path);
        }
        return false;
    }

    public static function list($dir)
    {
        $path = DATA_DIR . '/' . $dir;
        if (!is_dir($path)) return [];
        $files = [];
        foreach (scandir($path) as $file) {
            if ($file !== '.' && $file !== '..') {
                $files[] = $file;
            }
        }
        return $files;
    }
}

class RateLimit
{
    private static $defaultWindow = 60;   // 窗口秒数
    private static $defaultMax = 10;      // 窗口内最大请求数
    private static $maxKeys = 2000;       // 防止文件无限膨胀

    public static function check($bucket, $ip = null, $max = null, $window = null)
    {
        $ip = $ip ?? ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $max = $max ?? self::$defaultMax;
        $window = $window ?? self::$defaultWindow;
        $now = time();

        $file = DATA_DIR . '/ratelimit.json';
        $data = file_exists($file) ? json_decode(file_get_contents($file), true) ?? [] : [];
        $key = $bucket . '|' . $ip;
        $cutoff = $now - $window;

        // 清理本桶过期记录
        $data[$key] = array_values(array_filter($data[$key] ?? [], fn($t) => $t > $cutoff));

        // 超过阈值则拒绝
        if (count($data[$key]) >= $max) {
            // 顺手清理陈旧桶，防止攻击者塞爆文件
            if (count($data) > self::$maxKeys) {
                $data = array_filter($data, fn($times) => array_filter($times, fn($t) => $t > $cutoff));
            }
            self::persist($file, $data);
            return false;
        }

        $data[$key][] = $now;
        self::persist($file, $data);
        return true;
    }

    private static function persist($file, $data)
    {
        if (!is_dir(dirname($file))) mkdir(dirname($file), 0755, true);
        $tmpFile = $file . '.tmp.' . getmypid();
        if (file_put_contents($tmpFile, json_encode($data)) !== false) {
            rename($tmpFile, $file);
        }
    }
}

class Logger
{
    private static $levels = ['debug' => 0, 'info' => 1, 'warn' => 2, 'error' => 3];
    private static $maxFileSize = 1048576; // 1MB
    private static $keepFiles = 7;         // 保留 7 个历史日志

    public static function debug($msg, array $context = [])
    {
        self::write('debug', $msg, $context);
    }

    public static function info($msg, array $context = [])
    {
        self::write('info', $msg, $context);
    }

    public static function warn($msg, array $context = [])
    {
        self::write('warn', $msg, $context);
    }

    public static function error($msg, array $context = [])
    {
        self::write('error', $msg, $context);
    }

    private static function write($level, $msg, array $context)
    {
        // 最低日志级别(可通过 config.site.log_level 调整,默认 info)
        $minLevel = Config::get('site.log_level', 'info');
        if ((self::$levels[$level] ?? 0) < (self::$levels[$minLevel] ?? 1)) return;

        $logDir = DATA_DIR . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0755, true);

        $date = date('Y-m-d');
        $file = "{$logDir}/app-{$date}.log";

        // 文件过大时轮转(重命名为 .1)
        if (is_file($file) && filesize($file) > self::$maxFileSize) {
            $rotated = $file . '.1';
            if (is_file($rotated)) unlink($rotated);
            rename($file, $rotated);
        }

        // 清理超过 keepFiles 天的旧日志
        self::cleanupOldLogs($logDir);

        $time = date('H:i:s');
        $contextStr = empty($context) ? '' : ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
        $line = "[{$date} {$time}] [{$level}] {$msg}{$contextStr}\n";

        // 追加写入,加文件锁防并发
        @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
    }

    private static function cleanupOldLogs($logDir)
    {
        $files = glob("{$logDir}/app-*.log*") ?: [];
        $cutoff = time() - (self::$keepFiles * 86400);
        foreach ($files as $f) {
            if (filemtime($f) < $cutoff) @unlink($f);
        }
    }
}
class Auth
{
    private static $maxAttempts = 5;
    private static $lockoutTime = 900; // 15 minutes

    public static function check()
    {
        return Session::get('admin_logged_in', false) === true;
    }

    public static function login($password)
    {
        $adminPassword = Config::get('admin.password', '');
        if (empty($adminPassword)) {
            return false;
        }
        return password_verify($password, $adminPassword);
    }

    public static function isLoginLocked($ip)
    {
        $attempts = self::getLoginAttempts($ip);
        if (empty($attempts)) return false;
        if (count($attempts) >= self::$maxAttempts) {
            $lastAttempt = end($attempts);
            if (time() - $lastAttempt < self::$lockoutTime) {
                return true;
            }
            self::clearLoginFailures($ip);
        }
        return false;
    }

    public static function recordLoginFailure($ip)
    {
        $file = DATA_DIR . '/login_attempts.json';
        $data = file_exists($file) ? json_decode(file_get_contents($file), true) ?? [] : [];
        if (!isset($data[$ip])) $data[$ip] = [];
        $data[$ip][] = time();
        // 清理超过锁定时间的旧记录
        $cutoff = time() - self::$lockoutTime;
        $data[$ip] = array_filter($data[$ip], fn($t) => $t > $cutoff);
        if (empty($data[$ip])) unset($data[$ip]);
        // 原子写入（与 Storage 风格一致）
        $tmpFile = $file . '.tmp.' . getmypid();
        file_put_contents($tmpFile, json_encode($data));
        rename($tmpFile, $file);
    }

    public static function clearLoginFailures($ip)
    {
        $file = DATA_DIR . '/login_attempts.json';
        if (!file_exists($file)) return;
        $data = json_decode(file_get_contents($file), true) ?? [];
        unset($data[$ip]);
        $tmpFile = $file . '.tmp.' . getmypid();
        file_put_contents($tmpFile, json_encode($data));
        rename($tmpFile, $file);
    }

    private static function getLoginAttempts($ip)
    {
        $file = DATA_DIR . '/login_attempts.json';
        if (!file_exists($file)) return [];
        $data = json_decode(file_get_contents($file), true) ?? [];
        return $data[$ip] ?? [];
    }

    public static function getRemainingLockoutTime($ip)
    {
        $attempts = self::getLoginAttempts($ip);
        if (count($attempts) < self::$maxAttempts) return 0;
        $lastAttempt = end($attempts);
        $remaining = self::$lockoutTime - (time() - $lastAttempt);
        return max(0, $remaining);
    }

    public static function hashPassword($password)
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public static function logout()
    {
        Session::delete('admin_logged_in');
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            Response::redirect('/admin/login');
        }
    }
}

class Api
{
    public static function authenticate()
    {
        $token = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        $token = preg_replace('/^Bearer\s+/i', '', $token);
        $expected = Config::get('api.token', '');

        if (empty($expected)) return false;
        return hash_equals($expected, $token);
    }

    public static function json($data, $code = 200)
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function error($message, $code = 400)
    {
        self::json(['error' => $message], $code);
    }

    public static function requireAuth()
    {
        if (!self::authenticate()) {
            self::error('Unauthorized', 401);
        }
    }

    public static function crud($moduleName)
    {
        self::requireAuth();

        $meta = ModuleManager::get($moduleName);
        if (!$meta) {
            self::error('Module not found', 404);
        }

        $contentType = $meta['content_type'] ?? null;
        if (!$contentType || ($contentType['storage'] ?? '') === 'directory') {
            self::error('Module does not support CRUD');
        }

        $method = $_SERVER['REQUEST_METHOD'];
        $file = $contentType['file'];
        $items = Storage::json($file);

        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        preg_match('#^/api/' . preg_quote($moduleName) . '/items(?:/(\d+))?$#', $uri, $matches);
        $id = $matches[1] ?? null;

        switch ($method) {
            case 'GET':
                if ($id !== null) {
                    $item = null;
                    foreach ($items as $i) {
                        if (isset($i['id']) && (string)$i['id'] === $id) {
                            $item = $i;
                            break;
                        }
                    }
                    if (!$item) self::error('Not found', 404);
                    self::json($item);
                }
                self::json(['items' => $items, 'total' => count($items)]);
                break;

            case 'POST':
                $input = json_decode(file_get_contents('php://input'), true) ?? [];
                if (empty($input)) self::error('No data provided');

                $maxId = 0;
                foreach ($items as $i) {
                    if (isset($i['id']) && $i['id'] > $maxId) $maxId = $i['id'];
                }
                $input['id'] = $maxId + 1;
                if (!isset($input['created_at'])) $input['created_at'] = date('Y-m-d H:i:s');
                $items[] = $input;
                Storage::json($file, $items);
                self::json($input, 201);
                break;

            case 'PUT':
                if (!$id) self::error('ID required');
                $input = json_decode(file_get_contents('php://input'), true) ?? [];
                if (empty($input)) self::error('No data provided');

                $found = false;
                foreach ($items as &$i) {
                    if (isset($i['id']) && (string)$i['id'] === $id) {
                        $input['id'] = $i['id'];
                        if (!isset($input['created_at'])) $input['created_at'] = $i['created_at'] ?? '';
                        $input['updated_at'] = date('Y-m-d H:i:s');
                        $i = $input;
                        $found = true;
                        break;
                    }
                }
                if (!$found) self::error('Not found', 404);
                Storage::json($file, $items);
                self::json($input);
                break;

            case 'DELETE':
                if (!$id) self::error('ID required');
                $found = false;
                foreach ($items as $i) {
                    if (isset($i['id']) && (string)$i['id'] === $id) {
                        $found = true;
                        break;
                    }
                }
                if (!$found) self::error('Not found', 404);
                $items = array_values(array_filter($items, fn($i) => !isset($i['id']) || (string)$i['id'] !== $id));
                Storage::json($file, $items);
                self::json(['success' => true]);
                break;
        }
    }
}
