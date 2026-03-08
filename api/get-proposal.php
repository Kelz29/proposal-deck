<?php
/**
 * GET ?token=xxx - Returns proposal info if found: { "found": true, "email": "...", "token": "..." }
 * Token must be 24 hex characters.
 */
require __DIR__ . '/common.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
api_security_headers();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$token = isset($_GET['token']) ? trim($_GET['token']) : '';
if ($token === '' || !preg_match('/^[a-f0-9]{24}$/i', $token)) {
    http_response_code(400);
    echo json_encode(['error' => 'Valid token is required']);
    exit;
}

list($list, $fp) = api_load_proposals(false);
if ($fp) {
    flock($fp, LOCK_UN);
    fclose($fp);
}
if ($list === null) {
    http_response_code(503);
    echo json_encode(['error' => 'Service temporarily unavailable']);
    exit;
}
foreach ($list as $p) {
    if (isset($p['token']) && $p['token'] === $token) {
        echo json_encode(['found' => true, 'token' => $p['token'], 'email' => $p['email'] ?? '']);
        exit;
    }
}

http_response_code(404);
echo json_encode(['found' => false]);
