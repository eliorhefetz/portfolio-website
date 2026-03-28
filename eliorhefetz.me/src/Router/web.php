<?php

declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';
$uri = trim($uri, '/');

if ($uri === '') {
    $uri = '';
}

$error = $_GET['error'] ?? null;

function renderErrorPage(int $statusCode, ?string $viewName = null): void
{
    http_response_code($statusCode);

    $errorView = __DIR__ . '/../Views/Errors/' . ($viewName ?? (string)$statusCode) . '.php';

    if (file_exists($errorView)) {
        require $errorView;
    } else {
        echo $statusCode . ' - Error';
    }

    exit;
}

function requireExistingFile(string $path, string $type = 'File'): void
{
    if (!file_exists($path)) {
        error_log($type . ' not found: ' . $path);
        renderErrorPage(500, '500');
    }

    require $path;
}

if ($error !== null) {
    $errorCode = (int)$error;
    if ($errorCode <= 0) {
        $errorCode = 500;
    }

    renderErrorPage($errorCode);
}

$routes = require __DIR__ . '/routes/site.php';

$globalAssets = [
    'css' => [
        '/assets/css/accessibility.css',
    ],
    'js' => [
        '/assets/js/accessibility.js',
    ],
];

$route = $routes[$uri] ?? null;

if ($route === null) {
    renderErrorPage(404);
}

if (isset($route['method'])) {
    $expectedMethod = strtoupper((string)$route['method']);
    $actualMethod   = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

    if ($actualMethod !== $expectedMethod) {
        renderErrorPage(405);
    }
}

if (isset($route['api'])) {
    $apiFile = __DIR__ . '/' . ltrim($route['api'], '/');
    requireExistingFile($apiFile, 'API file');
    exit;
}

if (isset($route['view'])) {
    $viewFile = __DIR__ . '/../Views/' . $route['view'] . '.php';

    if (!file_exists($viewFile)) {
        error_log('View file not found: ' . $viewFile);
        renderErrorPage(500);
    }

    $pageTitle       = $route['title'] ?? 'Elior Hefetz | Portfolio';
    $pageDescription = $route['description'] ?? 'Software Engineering Student & Web Developer';
    $routeAssets = $route['assets'] ?? ['css' => [], 'js' => []];

$assets = [
    'css' => array_values(array_unique(array_merge(
        $globalAssets['css'] ?? [],
        $routeAssets['css'] ?? []
    ))),
    'js' => array_values(array_unique(array_merge(
        $globalAssets['js'] ?? [],
        $routeAssets['js'] ?? []
    ))),
];

    if (($route['view'] ?? '') === 'code-lab') {
        $repositoryFile = __DIR__ . '/../CodeLab/CodeLabRepository.php';

        if (!file_exists($repositoryFile)) {
            error_log('Code Lab repository not found: ' . $repositoryFile);
            renderErrorPage(500);
        }

        require $repositoryFile;
        $codeLabEntries = loadCodeLabEntries(__DIR__ . '/../CodeLab/Entries');
    }

    require __DIR__ . '/../Views/header.php';
    require $viewFile;
    require __DIR__ . '/../Views/footer.php';
    exit;
}

renderErrorPage(500);