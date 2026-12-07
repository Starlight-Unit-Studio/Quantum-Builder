<?php

declare(strict_types=1);

use QuantumBuilder\PrivacyNotice;

require __DIR__ . '/../src/PrivacyNotice.php';

function check(bool $condition, string $message): void
{
    if (!$condition) throw new RuntimeException($message);
}

$dir = sys_get_temp_dir() . '/qb-privacy-' . bin2hex(random_bytes(8));
mkdir($dir, 0700);
mkdir($dir . '/privacy', 0700);
try {
    check(PrivacyNotice::read($dir, 'de') === '', 'Missing notice must be empty');
    check(str_contains(PrivacyNotice::render('en', ''), 'has not provided'), 'Missing notice must be visible');
    check(PrivacyNotice::language(['en']) === 'de', 'Reject array input');
    file_put_contents($dir . '/privacy/de.txt', 'Operator & Co <script>alert(1)</script>');
    file_put_contents($dir . '/privacy/en.txt', 'English operator');
    $de = PrivacyNotice::render('de', PrivacyNotice::read($dir, 'de'));
    check(str_contains($de, 'Operator &amp; Co &lt;script&gt;'), 'Escape operator text');
    check(!str_contains($de, '<script>'), 'No executable script');
    check(!str_contains($de, 'Starlight Unit Studios'), 'No hardcoded controller');
    check(PrivacyNotice::read($dir, 'en') === 'English operator', 'Separate language files');
    check(PrivacyNotice::read($dir, '../en') !== 'English operator', 'Reject path traversal');
    file_put_contents($dir . '/privacy/en.txt', str_repeat('x', 131073));
    check(PrivacyNotice::read($dir, 'en') === '', 'Reject oversized file without truncation');
    unlink($dir . '/privacy/en.txt');
    if (function_exists('symlink') && @symlink($dir . '/privacy/de.txt', $dir . '/privacy/en.txt')) {
        check(PrivacyNotice::read($dir, 'en') === '', 'Do not publish symlink targets');
    }
} finally {
    if (is_file($dir . '/privacy/en.txt') || is_link($dir . '/privacy/en.txt')) unlink($dir . '/privacy/en.txt');
    if (is_file($dir . '/privacy/de.txt')) unlink($dir . '/privacy/de.txt');
    rmdir($dir . '/privacy');
    rmdir($dir);
}
echo "PASS: privacy notice files, missing state, escaping and operator separation\n";
