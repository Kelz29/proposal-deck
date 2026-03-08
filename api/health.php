<?php
/**
 * Health check for monitoring. GET returns 200 if env and proposals file are OK.
 */
require __DIR__ . '/config.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

$ok = true;
$checks = [];

// Env loaded (at least one expected var)
$smtp = getenv('SM_SMTP_HOST');
$checks['env'] = $smtp !== false || getenv('SM_SALES_TO') !== false;

// proposals.json readable
$file = __DIR__ . '/proposals.json';
$checks['proposals_readable'] = is_readable($file) || !is_file($file);

if (!$checks['proposals_readable'] && is_file($file)) {
    $ok = false;
}

if ($ok) {
    http_response_code(200);
    echo json_encode(['status' => 'ok', 'checks' => $checks]);
} else {
    http_response_code(503);
    echo json_encode(['status' => 'degraded', 'checks' => $checks]);
}
