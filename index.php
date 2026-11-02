<?php

/**
 * Universal Dual-Environment Entry Point (cPanel / Local XAMPP Fallback)
 *
 * This file allows running Laravel directly from the root directory on shared hosting
 * (cPanel public_html) or local XAMPP subdirectories without breaking routing or asset delivery.
 */

// 1. PHP Version Guard
if (version_compare(PHP_VERSION, '8.2.0', '<')) {
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><head><title>PHP Version Update Required</title><style>body{font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#0f172a;color:#f8fafc;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:20px}.card{background:#1e293b;border:1px solid #334155;border-radius:16px;max-width:550px;padding:32px;text-align:center;box-shadow:0 20px 25px -5px rgba(0,0,0,0.5)}h1{color:#f43f5e;font-size:22px;margin-top:0}code{background:#334155;color:#38bdf8;padding:2px 8px;border-radius:6px;font-size:14px}p{line-height:1.6;color:#94a3b8}.highlight{color:#f8fafc;font-weight:600}</style></head><body><div class="card"><h1>PHP Version Update Required</h1><p>Your server is currently running <span class="highlight">PHP ' . PHP_VERSION . '</span>.</p><p>Laravel requires <code>PHP 8.2</code> or higher to operate smoothly.</p><hr style="border:0;border-top:1px solid #334155;margin:24px 0"><p style="text-align:left;font-size:14px"><strong>How to fix this in cPanel:</strong><br>1. Log into your <strong>cPanel</strong> dashboard.<br>2. Search for <strong>MultiPHP Manager</strong>.<br>3. Select your domain (<strong>' . htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'your domain') . '</strong>).<br>4. Change the PHP version to <strong>PHP 8.2</strong> or <strong>PHP 8.3</strong> and click <strong>Apply</strong>.</p></div></body></html>';
    exit;
}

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

// Check vendor autoload
if (!file_exists(__DIR__.'/vendor/autoload.php')) {
    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    echo '<!DOCTYPE html><html><body style="font-family:sans-serif;background:#0f172a;color:#f8fafc;padding:50px;text-align:center"><h1>Missing Vendor Directory</h1><p>The <code>vendor/</code> directory is missing. Please ensure you uploaded the complete project zip or run <code>composer install</code> on your server.</p></body></html>';
    exit;
}

// Forward to Laravel's standard front controller
require_once __DIR__ . '/public/index.php';
