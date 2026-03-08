<?php
/**
 * Shared API helpers: security headers, rate limiting, proposals.json load/save with locking.
 * Include after config.php when needed.
 */

if (!function_exists('env')) {
    require __DIR__ . '/config.php';
}

if (function_exists('request_log')) {
    request_log();
}

function api_security_headers() {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

function api_get_client_ip() {
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'], 2);
        return trim($parts[0]);
    }
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Rate limit by IP. Returns true if allowed, false if rate limited (and sends 429).
 * @param string $key Endpoint key (e.g. 'request-access', 'submit-response', 'create-proposal')
 * @param int $maxRequests Max requests per window
 * @param int $windowSeconds Window in seconds
 */
function api_rate_limit($key, $maxRequests = 10, $windowSeconds = 60) {
    $ip = api_get_client_ip();
    $dir = __DIR__ . '/rate_limit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $file = $dir . '/' . md5($key . ':' . $ip) . '.json';
    $now = time();
    $cutoff = $now - $windowSeconds;
    $data = ['ts' => []];
    if (is_file($file)) {
        $raw = @file_get_contents($file);
        if ($raw) {
            $dec = json_decode($raw, true);
            if (isset($dec['ts']) && is_array($dec['ts'])) {
                $data['ts'] = array_values(array_filter($dec['ts'], function ($t) use ($cutoff) {
                    return $t > $cutoff;
                }));
            }
        }
    }
    $data['ts'][] = $now;
    if (count($data['ts']) > $maxRequests) {
        header('Content-Type: application/json');
        api_security_headers();
        http_response_code(429);
        echo json_encode(['error' => 'Too many requests. Please try again later.']);
        return false;
    }
    @file_put_contents($file, json_encode($data));
    return true;
}

define('PROPOSALS_FILE', __DIR__ . '/proposals.json');

/**
 * Load proposals.json with shared lock. Returns [list array or null if corrupt, file handle or null].
 * If $forWrite is true, uses exclusive lock (for subsequent save).
 */
function api_load_proposals($forWrite = false) {
    $file = PROPOSALS_FILE;
    if (!is_file($file)) {
        return [[], null];
    }
    $fp = fopen($file, $forWrite ? 'c+' : 'r');
    if (!$fp) {
        return [null, null];
    }
    $lock = $forWrite ? LOCK_EX : LOCK_SH;
    if (!flock($fp, $lock)) {
        fclose($fp);
        return [null, null];
    }
    $raw = stream_get_contents($fp);
    $list = json_decode($raw, true);
    if ($raw !== '' && $raw !== false && ($list === null && json_last_error() !== JSON_ERROR_NONE)) {
        flock($fp, LOCK_UN);
        fclose($fp);
        return [null, null];
    }
    if (!is_array($list)) {
        $list = [];
    }
    return [$list, $fp];
}

/**
 * Save proposals and release lock. Returns true on success.
 */
function api_save_proposals(array $list, $fp) {
    if (!$fp) {
        return false;
    }
    $file = PROPOSALS_FILE;
    ftruncate($fp, 0);
    rewind($fp);
    $written = fwrite($fp, json_encode($list, JSON_PRETTY_PRINT));
    flock($fp, LOCK_UN);
    fclose($fp);
    return $written !== false;
}
