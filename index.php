<?php

/**
 * Universal Dual-Environment Entry Point (cPanel / Local XAMPP Fallback)
 *
 * This file allows running Laravel directly from the root directory on shared hosting
 * (cPanel public_html) or local XAMPP subdirectories without breaking routing or asset delivery.
 */

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));

// Detect if running inside a subdirectory (e.g. /Bogura/)
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath = str_replace('\\', '/', dirname($scriptName));
$relativeUri = $uri;

if ($basePath !== '/' && $basePath !== '.' && !empty($basePath) && str_starts_with($uri, $basePath)) {
    $relativeUri = substr($uri, strlen($basePath));
}

// If a static file exists in the public directory, serve it directly
if (!empty($relativeUri) && $relativeUri !== '/' && file_exists(__DIR__ . '/public' . $relativeUri) && !is_dir(__DIR__ . '/public' . $relativeUri)) {
    $filePath = __DIR__ . '/public' . $relativeUri;
    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    
    $mimes = [
        'css' => 'text/css',
        'js' => 'application/javascript',
        'json' => 'application/json',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
    ];

    $contentType = $mimes[$extension] ?? (function_exists('mime_content_type') ? mime_content_type($filePath) : 'application/octet-stream');
    header('Content-Type: ' . $contentType);
    header('Content-Length: ' . filesize($filePath));
    readfile($filePath);
    exit;
}

// Forward to Laravel's standard front controller
require_once __DIR__ . '/public/index.php';
