<?php
/**
 * POST JSON: { "email": "client@example.com" }
 * Returns { "token": "...", "email": "..." } if a proposal exists for that email, else 404.
 */
require __DIR__ . '/common.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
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

if (!api_rate_limit('request-access', 10, 60)) {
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
$email = strtolower($email);

// Only these emails are allowed to access a proposal for now
$allowed_emails = ['andile@izitebele.co.za', 'kelello@smartmacmane.co.za', 'me@donaldpakkies.com'];
if (!in_array($email, array_map('strtolower', $allowed_emails), true)) {
    http_response_code(404);
    echo json_encode(['error' => 'No proposal found for this email']);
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
        if (!empty($p['responded_at'])) {
            if ($fp) {
                flock($fp, LOCK_UN);
                fclose($fp);
            }
            http_response_code(404);
            echo json_encode(['error' => 'No proposal found for this email.']);
            exit;
        }
        if ($fp) {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
        echo json_encode(['token' => $p['token'], 'email' => $p['email']]);
        exit;
    }
}

// First time: create proposal for this allowed email
$token = bin2hex(random_bytes(12));
$list[] = ['token' => $token, 'email' => $email, 'created_at' => date('c')];
if (!api_save_proposals($list, $fp)) {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to save']);
    exit;
}
echo json_encode(['token' => $token, 'email' => $email]);
