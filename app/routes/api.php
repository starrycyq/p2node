<?php

Router::get('/api', function() {
    Api::requireAuth();
    Api::json([
        'name' => 'P2Node API',
        'version' => '1.0.0',
        'endpoints' => [
            'modules' => '/api/modules',
            'config' => '/api/config',
            'theme' => '/api/theme',
            'stats' => '/api/stats',
        ]
    ]);
});

Router::get('/api/modules', function() {
    Api::requireAuth();
    $modules = ModuleManager::all();
    $enabled = Config::get('modules', []);
    $result = [];
    foreach ($modules as $name => $meta) {
        $result[$name] = $meta;
        $result[$name]['enabled'] = $enabled[$name]['enabled'] ?? false;
    }
    Api::json($result);
});

Router::get('/api/modules/([a-zA-Z0-9_-]+)', function($name) {
    Api::requireAuth();
    $meta = ModuleManager::get($name);
    if (!$meta) Api::error('Module not found', 404);
    $enabled = Config::get("modules.$name.enabled", false);
    $meta['enabled'] = $enabled;
    Api::json($meta);
});

Router::post('/api/modules/([a-zA-Z0-9_-]+)/enable', function($name) {
    Api::requireAuth();
    $meta = ModuleManager::get($name);
    if (!$meta) Api::error('Module not found', 404);
    ModuleManager::enable($name);
    Api::json(['success' => true, 'module' => $name, 'enabled' => true]);
});

Router::post('/api/modules/([a-zA-Z0-9_-]+)/disable', function($name) {
    Api::requireAuth();
    $meta = ModuleManager::get($name);
    if (!$meta) Api::error('Module not found', 404);
    ModuleManager::disable($name);
    Api::json(['success' => true, 'module' => $name, 'enabled' => false]);
});

Router::get('/api/config', function() {
    Api::requireAuth();
    $config = Config::get();
    unset($config['admin']['password']);
    unset($config['api']['token']);
    Api::json($config);
});

Router::put('/api/config', function() {
    Api::requireAuth();
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    if (empty($input)) Api::error('No data provided');

    $blockedKeys = ['admin.password', 'admin.installed', 'api.token'];
    foreach ($input as $key => $value) {
        if (in_array($key, $blockedKeys, true)) {
            Api::error("Cannot modify $key");
        }
        Config::set($key, $value);
    }
    Config::save();
    Api::json(['success' => true]);
});

Router::get('/api/theme', function() {
    Api::requireAuth();
    Api::json(Config::get('theme'));
});

Router::put('/api/theme', function() {
    Api::requireAuth();
    $input = json_decode(file_get_contents('php://input'), true) ?? [];
    foreach ($input as $key => $value) {
        Config::set("theme.$key", $value);
    }
    Config::save();
    Api::json(['success' => true, 'theme' => Config::get('theme')]);
});

Router::get('/api/stats', function() {
    Api::requireAuth();
    $stats = [];
    foreach (ModuleManager::getEnabled() as $name => $meta) {
        if (!isset($meta['content_type'])) continue;
        $file = $meta['content_type']['file'] ?? null;
        if ($file) {
            $stats[$name] = count(Storage::json($file));
        }
    }
    $stats['files'] = count(Storage::list('uploads'));
    Api::json($stats);
});

// ===== 模块 CRUD:遍历有 content_type 的模块自动注册 =====
// 路由格式:/api/{module}/items  和  /api/{module}/items/{id}
// 模块在 module.json 中声明 content_type.storage=json 即可自动获得 CRUD API
// 核心模块始终注册,非核心模块需在 config.modules.{name}.enabled=true 时才注册
$registeredModules = ModuleManager::all();
foreach ($registeredModules as $name => $meta) {
    if (!isset($meta['content_type'])) continue;
    if (($meta['content_type']['storage'] ?? '') === 'directory') continue;

    // 检查模块是否启用(核心模块始终启用)
    $isEnabled = isset($meta['core']) && $meta['core'];
    if (!$isEnabled) {
        $modConfig = Config::get("modules.{$name}");
        if (!($modConfig['enabled'] ?? false)) continue;
    }

    Router::any('/api/' . $name . '/items', function () use ($name) {
        Api::crud($name);
    });
    Router::any('/api/' . $name . '/items/(\d+)', function ($id) use ($name) {
        // 将 id 放回 REQUEST_URI 让 Api::crud 内部正则解析
        $_SERVER['REQUEST_URI'] = '/api/' . $name . '/items/' . $id;
        Api::crud($name);
    });
}

Router::post('/api/files/upload', function() {
    Api::requireAuth();
    $file = Request::validateUpload('file');
    if (!$file) {
        Api::error('Upload failed or invalid file type');
    }
    $uploadDir = DATA_DIR . '/uploads';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
    move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $filename);
    Api::json(['success' => true, 'filename' => $filename], 201);
});

Router::delete('/api/files/(.+)', function($filename) {
    Api::requireAuth();
    $path = DATA_DIR . '/uploads/' . basename($filename);
    if (!file_exists($path)) Api::error('File not found', 404);
    unlink($path);
    Api::json(['success' => true]);
});