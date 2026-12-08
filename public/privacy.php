<?php

declare(strict_types=1);

use QuantumBuilder\Config;
use QuantumBuilder\PrivacyNotice;

// Deliberately independent of bootstrap, authentication, sessions and the database.
require __DIR__ . '/../src/Config.php';
require __DIR__ . '/../src/PrivacyNotice.php';

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; frame-ancestors 'none'; base-uri 'none'; form-action 'none'");
$method = $_SERVER['REQUEST_METHOD'] ?? '';
if ($method !== 'GET' && $method !== 'HEAD') {
    header('Allow: GET, HEAD');
    http_response_code(405);
    exit;
}
$language = PrivacyNotice::language($_GET['lang'] ?? null);
if ($method === 'GET') {
    echo PrivacyNotice::render($language, PrivacyNotice::read(Config::dataDir(), $language));
}
