<?php
/**
 * Load .env from api/ or project root. Sets getenv() for SM_SMTP_* and SM_SALES_TO.
 */
$envFiles = [__DIR__ . '/.env', __DIR__ . '/../.env'];
foreach ($envFiles as $path) {
    if (is_file($path) && is_readable($path)) {
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) continue;
            if (strpos($line, '=') === false) continue;
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value, " \t\"'");
            putenv("$key=$value");
            $_ENV[$key] = $value;
        }
        break;
    }
}

function env($key, $default = null) {
    $v = getenv($key);
    return $v !== false ? $v : $default;
}

/**
 * Append one line to the request log (method + path). Safe to call from CLI (no-op).
 */
function request_log() {
    if (php_sapi_name() === 'cli') {
        return;
    }
    $dir = __DIR__ . '/logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $file = $dir . '/requests.log';
    $line = date('c') . ' ' . ($_SERVER['REQUEST_METHOD'] ?? '') . ' ' . ($_SERVER['REQUEST_URI'] ?? '') . "\n";
    @file_put_contents($file, $line, FILE_APPEND | LOCK_EX);
}
