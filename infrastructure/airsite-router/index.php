<?php
declare(strict_types=1);

$host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$host = preg_replace('/:\\d+$/', '', $host);

if (!preg_match('/^([a-z0-9-]+)\\.preview\\.airsite\\.be$/', $host, $matches)) {
    http_response_code(404);
    exit('AIRSITE preview not found.');
}

$slug = $matches[1];
$airsiteRoot = dirname(__DIR__);
$siteRoot = $airsiteRoot . '/previews/' . $slug;
$siteRootReal = realpath($siteRoot);

if ($siteRootReal === false || !is_dir($siteRootReal)) {
    http_response_code(404);
    exit('Preview not provisioned.');
}

$requestPath = (string)(parse_url((string)($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?? '/');
$requestPath = rawurldecode($requestPath);

if (str_contains($requestPath, "\0")) {
    http_response_code(400);
    exit('Bad request.');
}

$relative = ltrim($requestPath, '/');
if ($relative === '' || str_ends_with($requestPath, '/')) {
    $relative .= 'index.html';
}

$candidate = $siteRootReal . '/' . $relative;
$real = realpath($candidate);

$isInsideSite = static function (string $path, string $root): bool {
    return $path === $root || str_starts_with($path, $root . DIRECTORY_SEPARATOR);
};

if ($real === false || !$isInsideSite($real, $siteRootReal) || !is_file($real)) {
    // Fallback utile pour les previews one-page / SPA.
    $fallback = $siteRootReal . '/index.html';
    if (!is_file($fallback)) {
        http_response_code(404);
        exit('File not found.');
    }
    $real = $fallback;
}

$extension = strtolower(pathinfo($real, PATHINFO_EXTENSION));
$mimeMap = [
    'html' => 'text/html; charset=UTF-8',
    'htm'  => 'text/html; charset=UTF-8',
    'css'  => 'text/css; charset=UTF-8',
    'js'   => 'application/javascript; charset=UTF-8',
    'json' => 'application/json; charset=UTF-8',
    'svg'  => 'image/svg+xml',
    'png'  => 'image/png',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'webp' => 'image/webp',
    'gif'  => 'image/gif',
    'ico'  => 'image/x-icon',
    'woff' => 'font/woff',
    'woff2'=> 'font/woff2',
    'mp4'  => 'video/mp4',
    'webm' => 'video/webm',
    'pdf'  => 'application/pdf',
    'xml'  => 'application/xml; charset=UTF-8',
    'txt'  => 'text/plain; charset=UTF-8',
];

$contentType = $mimeMap[$extension] ?? 'application/octet-stream';
$size = filesize($real);

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Content-Type: ' . $contentType);

if (in_array($extension, ['html', 'htm'], true)) {
    header('Cache-Control: no-cache, no-store, must-revalidate');
} else {
    header('Cache-Control: public, max-age=3600');
}

if ($size === false) {
    http_response_code(500);
    exit('Unable to read preview.');
}

// Support HTTP Range pour les vidéos et gros médias.
$range = $_SERVER['HTTP_RANGE'] ?? null;
if (is_string($range) && preg_match('/bytes=(\\d*)-(\\d*)/', $range, $m)) {
    $start = $m[1] !== '' ? (int)$m[1] : 0;
    $end = $m[2] !== '' ? (int)$m[2] : ($size - 1);

    if ($start < 0 || $end < $start || $start >= $size) {
        header('Content-Range: bytes */' . $size);
        http_response_code(416);
        exit;
    }

    $end = min($end, $size - 1);
    $length = $end - $start + 1;

    http_response_code(206);
    header('Accept-Ranges: bytes');
    header("Content-Range: bytes {$start}-{$end}/{$size}");
    header('Content-Length: ' . $length);

    $handle = fopen($real, 'rb');
    if ($handle === false) {
        http_response_code(500);
        exit;
    }

    fseek($handle, $start);
    $remaining = $length;
    while ($remaining > 0 && !feof($handle)) {
        $chunk = fread($handle, min(1024 * 1024, $remaining));
        if ($chunk === false) {
            break;
        }
        echo $chunk;
        $remaining -= strlen($chunk);
        flush();
    }
    fclose($handle);
    exit;
}

header('Accept-Ranges: bytes');
header('Content-Length: ' . $size);
readfile($real);
