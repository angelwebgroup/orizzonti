<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);
    session_start();
}

function sendSecurityHeaders(): void
{
    if (headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}

function siteConfig(): array
{
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/../config/site.php';
    }
    return $config;
}

function catalogData(): array
{
    static $catalog = null;
    if ($catalog === null) {
        $catalog = require __DIR__ . '/../data/catalog.php';
    }
    return $catalog;
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function assetUrl(string $path): string
{
    $clean = ltrim($path, '/');
    $full  = dirname(__DIR__) . '/' . $clean;
    $ver   = is_file($full) ? (string)filemtime($full) : '1';
    return $clean . '?v=' . $ver;
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function isNavActive(string $itemSlug, string $currentSlug, array $children = []): bool
{
    if ($itemSlug === $currentSlug) {
        return true;
    }
    foreach ($children as $child) {
        if (($child['slug'] ?? '') === $currentSlug) {
            return true;
        }
    }
    return false;
}

function enquireUrl(string $productLabel): string
{
    return 'enquiry.php?product=' . rawurlencode($productLabel);
}
