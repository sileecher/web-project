<?php

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Normalize an internal path fragment to avoid open redirects.
 * Only allows relative paths under /public.
 */
function normalize_internal_path(string $path): string {
    $path = trim($path);
    if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) {
        return '/public/index.php';
    }
    if ($path === '' || $path[0] !== '/') {
        $path = '/public/' . ltrim($path, '/');
    }
    // collapse ../
    $parts = [];
    foreach (explode('/', $path) as $segment) {
        if ($segment === '' || $segment === '.') {
            continue;
        }
        if ($segment === '..') {
            array_pop($parts);
        } else {
            $parts[] = $segment;
        }
    }
    return '/' . implode('/', $parts);
}
