<?php
/**
 * Vercel Serverless Entry Point & Router
 */
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = '/' . ltrim($uri, '/');

// Admin routing
if (strpos($uri, '/admin') === 0) {
    $sub = substr($uri, 6);
    $sub = ltrim($sub, '/');
    if ($sub === '' || $sub === 'index.php') {
        require __DIR__ . '/../admin/dashboard.php';
        exit;
    }
    $target = __DIR__ . '/../admin/' . $sub;
    if (file_exists($target) && is_file($target)) {
        require $target;
        exit;
    }
    if (file_exists($target . '.php')) {
        require $target . '.php';
        exit;
    }
}

// Main website
require __DIR__ . '/../index.php';
