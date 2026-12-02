<?php
// Router untuk PHP built-in server
// Jalankan: php -S localhost:8000 router.php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

$path = $uri === '/' ? '/dashboard' : $uri;
if (substr($path, -4) === '.php') {
    $pagePath = __DIR__ . '/pages' . $path;
} else {
    $pagePath = __DIR__ . '/pages' . $path . '.php';
}

require_once $pagePath;
