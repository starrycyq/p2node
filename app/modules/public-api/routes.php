<?php
Router::get('/public-api', function () {
    $dataFile = DATA_DIR . '/verified_apis.json';
    $all = [];
    if (file_exists($dataFile)) {
        $all = json_decode(file_get_contents($dataFile), true);
    }
    Template::render('public-api/list', [
        'title' => '公共API聚合',
        'summary' => $all['summary'] ?? ['total' => 0, 'categories' => 0],
        'apis' => $all['categories'] ?? []
    ]);
});

Router::get('/public-api/proxy', function () {
    $url = isset($_GET['url']) ? $_GET['url'] : '';
    if (!$url) {
        Response::json(['error' => 'Missing URL parameter']);
    }

    // 白名单：只允许代理已知的公共 API 域名
    $allowedHosts = [
        'api.github.com',
        'api.spacexdata.com',
        'api.open-meteo.com',
        'api.thecatapi.com',
        'api.thedogapi.com',
        'dog.ceo',
        'pokeapi.co',
        'restcountries.com',
        'api.quotable.io',
        'jsonplaceholder.typicode.com',
    ];

    $host = parse_url($url, PHP_URL_HOST);
    if (!$host) {
        Response::json(['error' => 'Invalid URL']);
    }

    $allowed = false;
    foreach ($allowedHosts as $allowedHost) {
        if ($host === $allowedHost) {
            $allowed = true;
            break;
        }
    }

    if (!$allowed) {
        Response::json(['error' => 'Domain not allowed'], 403);
    }

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 3,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        CURLOPT_HTTPHEADER => ['Accept: application/json, */*']
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    curl_close($ch);

    if ($response === false) {
        header('Content-Type: application/json');
        echo json_encode(['error' => '请求失败或超时']);
        return;
    }

    header('Content-Type: application/json; charset=utf-8');
    // 始终返回 JSON，防止 XSS
    if ($contentType && strpos($contentType, 'application/json') !== false) {
        header('Content-Type: ' . $contentType);
    } else {
        header('Content-Type: application/json');
        // 尝试将非 JSON 响应包装为 JSON
        $decoded = json_decode($response, true);
        if ($decoded === null) {
            echo json_encode(['raw' => $response]);
            return;
        }
        echo json_encode($decoded);
        return;
    }
    echo $response;
});

Router::get('/public-api/view/(.+?)/(.+)', function ($category, $apiName) {
    $category = urldecode($category);
    $apiName = urldecode($apiName);
    $dataFile = DATA_DIR . '/verified_apis.json';
    $api = null;
    if (file_exists($dataFile)) {
        $all = json_decode(file_get_contents($dataFile), true);
        $apis = $all['categories'][$category]['apis'] ?? [];
        foreach ($apis as $a) {
            if ($a['name'] === $apiName) {
                $api = $a;
                break;
            }
        }
    }
    if (!$api) {
        http_response_code(404);
        Template::render('404', ['title' => 'API不存在']);
        return;
    }
    Template::render('public-api/view', [
        'title' => $api['name'] . ' - 公共API',
        'api' => $api,
        'category' => $category
    ]);
});

Router::get('/public-api/category/(.+)', function ($category) {
    $category = urldecode($category);
    $dataFile = DATA_DIR . '/verified_apis.json';
    $allApis = [];
    if (file_exists($dataFile)) {
        $all = json_decode(file_get_contents($dataFile), true);
        $allApis = $all['categories'][$category]['apis'] ?? [];
    }

    $page = max(1, intval($_GET['page'] ?? 1));
    $perPage = 20;
    $total = count($allApis);
    $totalPages = max(1, ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;
    $apis = array_slice($allApis, $offset, $perPage);

    Template::render('public-api/category', [
        'title' => $category . ' - 公共API',
        'category' => $category,
        'apis' => $apis,
        'count' => $total,
        'page' => $page,
        'totalPages' => $totalPages,
        'allApisCount' => count($allApis)
    ]);
});
