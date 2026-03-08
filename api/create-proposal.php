<?php
/**
 * POST JSON: { "email": "client@example.com" }
 * Creates a proposal record. Requires X-API-Key or Authorization header matching SM_CREATE_PROPOSAL_SECRET.
 */
require __DIR__ . '/common.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-API-Key, Authorization');
api_security_headers();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$secret = env('SM_CREATE_PROPOSAL_SECRET', '');
if ($secret === '') {
    error_log('[proposal] create-proposal: SM_CREATE_PROPOSAL_SECRET not set');
    http_response_code(503);
    echo json_encode(['error' => 'Create proposal is not configured']);
    exit;
}
$apiKey = '';
if (!empty($_SERVER['HTTP_X_API_KEY'])) {
    $apiKey = trim($_SERVER['HTTP_X_API_KEY']);
} elseif (!empty($_SERVER['HTTP_AUTHORIZATION']) && preg_match('/^Bearer\s+(.+)$/i', $_SERVER['HTTP_AUTHORIZATION'], $m)) {
    $apiKey = trim($m[1]);
}
if (!hash_equals($secret, $apiKey)) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if (!api_rate_limit('create-proposal', 5, 60)) {
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
$email = isset($data['email']) ? trim($data['email']) : '';
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Valid email is required']);
    exit;
}

list($list, $fp) = api_load_proposals(true);
if ($list === null) {
    http_response_code(503);
    echo json_encode(['error' => 'Service temporarily unavailable']);
    exit;
}
$email_lower = strtolower($email);
foreach ($list as $p) {
    if (isset($p['email']) && strtolower($p['email']) === $email_lower) {
        if ($fp) {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
        $base = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : 'https://proposal.smartmacmane.co.za';
        echo json_encode([
            'token' => $p['token'],
            'email' => $p['email'],
            'link' => rtrim($base, '/') . '/p/' . $p['token'],
            'message' => 'Proposal already exists for this email.',
        ]);
        exit;
    }
}

$token = bin2hex(random_bytes(12));
$list[] = ['token' => $token, 'email' => $email, 'created_at' => date('c')];
if (!api_save_proposals($list, $fp)) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not save proposal']);
    exit;
}

$base = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : 'https://proposal.smartmacmane.co.za';
echo json_encode([
    'token' => $token,
    'email' => $email,
    'link' => rtrim($base, '/') . '/p/' . $token,
]);
