<?php
/**
 * POST JSON: proposal response. Sends full details to SM_SALES_TO via SMTP.
 * Body: action, name, date, email?, phone?, company?, signature_data_url, rejection_reasons?, proposal_token?
 */
ob_start();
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

if (!api_rate_limit('submit-response', 10, 60)) {
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!$data) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid JSON']);
    exit;
}

$action = isset($data['action']) ? trim($data['action']) : '';
$name = isset($data['name']) ? trim($data['name']) : '';
$date = isset($data['date']) ? trim($data['date']) : '';
$email = isset($data['email']) ? trim($data['email']) : '';
$phone = isset($data['phone']) ? trim($data['phone']) : '';
$company = isset($data['company']) ? trim($data['company']) : '';
$signature_data_url = isset($data['signature_data_url']) ? $data['signature_data_url'] : '';
$rejection_reasons = isset($data['rejection_reasons']) ? trim($data['rejection_reasons']) : '';
$proposal_token = isset($data['proposal_token']) ? trim($data['proposal_token']) : '';
$proposal_email = isset($data['proposal_email']) ? trim($data['proposal_email']) : '';

// Input size limits (audit)
define('MAX_NAME', 500);
define('MAX_COMPANY', 500);
define('MAX_REJECTION_REASONS', 2000);
define('MAX_SIGNATURE_DECODED_BYTES', 2 * 1024 * 1024);

if ($action === '') {
    http_response_code(400);
    echo json_encode(['error' => 'action is required']);
    exit;
}
if (!in_array(strtolower($action), ['accept', 'reject'], true)) {
    http_response_code(400);
    echo json_encode(['error' => 'action must be accept or reject']);
    exit;
}
if ($name === '') {
    http_response_code(400);
    echo json_encode(['error' => 'name is required']);
    exit;
}
if (strlen($name) > MAX_NAME) {
    http_response_code(400);
    echo json_encode(['error' => 'name is too long']);
    exit;
}
if ($date === '') {
    http_response_code(400);
    echo json_encode(['error' => 'date is required']);
    exit;
}
$dateObj = DateTime::createFromFormat('Y-m-d', $date);
if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
    http_response_code(400);
    echo json_encode(['error' => 'date must be YYYY-MM-DD']);
    exit;
}
if ($signature_data_url === '' || strpos($signature_data_url, 'data:image/') !== 0) {
    http_response_code(400);
    echo json_encode(['error' => 'signature is required']);
    exit;
}
if (strlen($signature_data_url) > 4 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['error' => 'signature image is too large']);
    exit;
}
if (preg_match('/^data:image\/\w+;base64,(.+)$/', $signature_data_url, $m)) {
    $decoded = base64_decode($m[1], true);
    if ($decoded !== false && strlen($decoded) > MAX_SIGNATURE_DECODED_BYTES) {
        http_response_code(400);
        echo json_encode(['error' => 'signature image is too large']);
        exit;
    }
}
if ($email === '') {
    http_response_code(400);
    echo json_encode(['error' => 'email is required']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'valid email is required']);
    exit;
}
if ($phone === '') {
    http_response_code(400);
    echo json_encode(['error' => 'phone is required']);
    exit;
}
if ($company === '') {
    http_response_code(400);
    echo json_encode(['error' => 'company is required']);
    exit;
}
if (strlen($company) > MAX_COMPANY) {
    http_response_code(400);
    echo json_encode(['error' => 'company is too long']);
    exit;
}
if (strtolower($action) === 'reject' && $rejection_reasons === '') {
    http_response_code(400);
    echo json_encode(['error' => 'reason for declining is required when declining']);
    exit;
}
if (strlen($rejection_reasons) > MAX_REJECTION_REASONS) {
    http_response_code(400);
    echo json_encode(['error' => 'rejection reasons text is too long']);
    exit;
}

$status_label = strtoupper($action) === 'ACCEPT' ? 'Accepted' : 'Declined';
$to = env('SM_SALES_TO', 'sales@smartmacmane.co.za');
$from = env('SM_SMTP_USER', $to);
$subject = "Proposal response: $status_label – $name";

$body = "PROPOSAL RESPONSE – ALL DETAILS\n";
$body .= str_repeat('=', 50) . "\n\n";
$body .= "Outcome:        $status_label\n";
$body .= "Name:           $name\n";
$body .= "Date:           $date\n";
if ($email !== '') $body .= "Email:          $email\n";
if ($phone !== '') $body .= "Phone:          $phone\n";
if ($company !== '') $body .= "Company:        $company\n";
if ($proposal_token !== '') $body .= "Proposal link:  " . (isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '') . "/p/$proposal_token\n";
if ($proposal_email !== '') $body .= "Proposal for:   $proposal_email\n";
$body .= "\n";
if (strtolower($action) === 'reject' && $rejection_reasons !== '') {
    $body .= "Reason(s) for declining:\n$rejection_reasons\n\n";
}
$body .= str_repeat('=', 50) . "\n";
$body .= "Sent from proposal.smartmacmane.co.za\n";

$body_html = '<html><body style="font-family:sans-serif;">';
$body_html .= '<h2>Proposal response: ' . htmlspecialchars($status_label) . '</h2>';
$body_html .= '<table style="border-collapse:collapse;">';
$body_html .= '<tr><td style="padding:4px 12px 4px 0;font-weight:bold;">Outcome</td><td>' . htmlspecialchars($status_label) . '</td></tr>';
$body_html .= '<tr><td style="padding:4px 12px 4px 0;font-weight:bold;">Name</td><td>' . htmlspecialchars($name) . '</td></tr>';
$body_html .= '<tr><td style="padding:4px 12px 4px 0;font-weight:bold;">Date</td><td>' . htmlspecialchars($date) . '</td></tr>';
if ($email !== '') $body_html .= '<tr><td style="padding:4px 12px 4px 0;font-weight:bold;">Email</td><td>' . htmlspecialchars($email) . '</td></tr>';
if ($phone !== '') $body_html .= '<tr><td style="padding:4px 12px 4px 0;font-weight:bold;">Phone</td><td>' . htmlspecialchars($phone) . '</td></tr>';
if ($company !== '') $body_html .= '<tr><td style="padding:4px 12px 4px 0;font-weight:bold;">Company</td><td>' . htmlspecialchars($company) . '</td></tr>';
if ($proposal_token !== '') $body_html .= '<tr><td style="padding:4px 12px 4px 0;font-weight:bold;">Proposal token</td><td>' . htmlspecialchars($proposal_token) . '</td></tr>';
if ($proposal_email !== '') $body_html .= '<tr><td style="padding:4px 12px 4px 0;font-weight:bold;">Proposal for</td><td>' . htmlspecialchars($proposal_email) . '</td></tr>';
$body_html .= '</table>';
if (strtolower($action) === 'reject' && $rejection_reasons !== '') {
    $body_html .= '<p><strong>Reason(s) for declining:</strong></p><p>' . nl2br(htmlspecialchars($rejection_reasons)) . '</p>';
}
$body_html .= '<p style="margin-top:24px;color:#666;">Sent from proposal.smartmacmane.co.za</p></body></html>';

$signature_binary = null;
if (preg_match('/^data:image\/\w+;base64,(.+)$/', $signature_data_url, $m)) {
    $signature_binary = base64_decode($m[1], true);
}

$host = env('SM_SMTP_HOST');
$port = (int) env('SM_SMTP_PORT', 465);
$user = env('SM_SMTP_USER');
$pass = env('SM_SMTP_PASS');

if (!$host || !$user || !$pass) {
    error_log("[proposal] Email not sent: SMTP not configured. Response: $status_label from $name");
    echo json_encode(['ok' => true, 'message' => 'Thank you. Your response has been recorded.']);
    exit;
}

$boundary = '----' . bin2hex(random_bytes(8));
$boundary_alt = '----' . bin2hex(random_bytes(8));
$headers = "From: $from\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: multipart/mixed; boundary=\"$boundary\"\r\n";
$body_mail = "--$boundary\r\n";
$body_mail .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
$body_mail .= $body . "\r\n";
$body_mail .= "--$boundary\r\n";
$body_mail .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
$body_mail .= $body_html . "\r\n";
if ($signature_binary) {
    $body_mail .= "--$boundary\r\n";
    $body_mail .= "Content-Type: image/png; name=signature.png\r\n";
    $body_mail .= "Content-Transfer-Encoding: base64\r\n";
    $body_mail .= "Content-Disposition: attachment; filename=signature.png\r\n\r\n";
    $body_mail .= chunk_split(base64_encode($signature_binary)) . "\r\n";
}
$body_mail .= "--$boundary--\r\n";

$enc = $port === 465 ? 'ssl' : 'tls';
$smtp = @stream_socket_client("$enc://$host:$port", $errno, $errstr, 15);
if (!$smtp) {
    error_log("[proposal] SMTP connect failed: $errstr ($errno)");
    http_response_code(500);
    echo json_encode(['error' => 'Failed to send notification']);
    exit;
}

stream_set_timeout($smtp, 10);
$read = [$smtp];
$write = [$smtp];
$except = null;
function smtp_cmd($sock, $cmd) {
    fwrite($sock, $cmd . "\r\n");
    $r = '';
    while ($line = fgets($sock)) {
        $r .= $line;
        if (strlen($line) < 4 || $line[3] !== '-') break;
    }
    return $r;
}
smtp_cmd($smtp, "EHLO " . ($_SERVER['SERVER_NAME'] ?? '127.0.0.1'));
smtp_cmd($smtp, "AUTH LOGIN");
smtp_cmd($smtp, base64_encode($user));
smtp_cmd($smtp, base64_encode($pass));
smtp_cmd($smtp, "MAIL FROM:<$from>");
smtp_cmd($smtp, "RCPT TO:<$to>");
smtp_cmd($smtp, "DATA");
fwrite($smtp, "Subject: $subject\r\n");
fwrite($smtp, $headers);
fwrite($smtp, "\r\n");
fwrite($smtp, $body_mail);
fwrite($smtp, "\r\n.\r\n");

// When accepted, send a copy to the person who accepted (form email or proposal email)
$copy_to = null;
if (strtolower($action) === 'accept') {
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $copy_to = $email;
    } elseif ($proposal_email !== '' && filter_var($proposal_email, FILTER_VALIDATE_EMAIL)) {
        $copy_to = $proposal_email;
    }
    if ($copy_to && strtolower($copy_to) !== strtolower($to)) {
        $subject_copy = "Your copy: $subject";
        smtp_cmd($smtp, "MAIL FROM:<$from>");
        smtp_cmd($smtp, "RCPT TO:<$copy_to>");
        smtp_cmd($smtp, "DATA");
        fwrite($smtp, "Subject: $subject_copy\r\n");
        fwrite($smtp, $headers);
        fwrite($smtp, "\r\n");
        fwrite($smtp, $body_mail);
        fwrite($smtp, "\r\n.\r\n");
    }
}

smtp_cmd($smtp, "QUIT");
fclose($smtp);

// Mark this proposal as responded so this email cannot access the proposal again (with file locking)
if ($proposal_token !== '' || $proposal_email !== '') {
    list($list, $fp) = api_load_proposals(true);
    if ($list !== null) {
        $updated = false;
        foreach ($list as $i => $p) {
            $match = ($proposal_token !== '' && isset($p['token']) && $p['token'] === $proposal_token)
                || ($proposal_email !== '' && isset($p['email']) && strtolower($p['email']) === strtolower($proposal_email));
            if ($match) {
                $list[$i]['responded_at'] = date('c');
                $updated = true;
                break;
            }
        }
        if ($updated) {
            api_save_proposals($list, $fp);
        } elseif ($fp) {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}

// Generate PDF and email to respondent and sales
$pdf_binary = null;
$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    $proposal_html_file = __DIR__ . '/proposal-pdf-html.php';
    if (is_file($proposal_html_file)) {
        try {
            require_once $autoload;
            $proposal_html = require $proposal_html_file;
            $signature_img = '';
            if ($signature_data_url !== '' && strpos($signature_data_url, 'data:image/') === 0) {
                $signature_img = '<img src="' . $signature_data_url . '" alt="Signature" style="max-width:400px;height:auto;border:1px solid #ccc;" />';
            } else {
                $signature_img = '<p style="color:#666;">No signature provided.</p>';
            }
            $proposal_html = str_replace('{{SIGNATURE_NAME}}', htmlspecialchars($name, ENT_QUOTES, 'UTF-8'), $proposal_html);
            $proposal_html = str_replace('{{SIGNATURE_DATE}}', htmlspecialchars($date, ENT_QUOTES, 'UTF-8'), $proposal_html);
            $proposal_html = str_replace('{{SIGNATURE_IMG}}', $signature_img, $proposal_html);
            $dompdf = new \Dompdf\Dompdf(['isRemoteEnabled' => false]);
            $dompdf->loadHtml($proposal_html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            $pdf_binary = $dompdf->output();
        } catch (Throwable $e) {
            error_log("[proposal] PDF generation failed: " . $e->getMessage());
        }
    }
}

if ($pdf_binary && $host && $user && $pass) {
    $pdf_subject = "NFC Runner Attendance & Rewards – Proposal PDF (with your signature)";
    $pdf_body_plain = "Please find the proposal document with your signed signature attached.\r\n\r\nSmart Macmane";
    $pdf_body_html = '<p>Please find the proposal document with your signed signature attached.</p><p>Smart Macmane</p>';
    $pdf_boundary = '----' . bin2hex(random_bytes(8));
    $pdf_headers = "From: $from\r\nMIME-Version: 1.0\r\nContent-Type: multipart/mixed; boundary=\"{$pdf_boundary}\"\r\n";
    $pdf_mail = "\r\n--{$pdf_boundary}\r\n";
    $pdf_mail .= "Content-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 7bit\r\n\r\n";
    $pdf_mail .= $pdf_body_plain . "\r\n";
    $pdf_mail .= "\r\n--{$pdf_boundary}\r\n";
    $pdf_mail .= "Content-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: 7bit\r\n\r\n";
    $pdf_mail .= $pdf_body_html . "\r\n";
    $pdf_mail .= "\r\n--{$pdf_boundary}\r\n";
    $pdf_mail .= "Content-Type: application/pdf; name=\"proposal-signed.pdf\"\r\n";
    $pdf_mail .= "Content-Transfer-Encoding: base64\r\n";
    $pdf_mail .= "Content-Disposition: attachment; filename=\"proposal-signed.pdf\"\r\n\r\n";
    $pdf_mail .= chunk_split(base64_encode($pdf_binary), 76, "\r\n");
    $pdf_mail .= "\r\n--{$pdf_boundary}--\r\n";

    $pdf_recipients = [];
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pdf_recipients[strtolower($email)] = $email;
    }
    if ($proposal_email !== '' && filter_var($proposal_email, FILTER_VALIDATE_EMAIL) && !isset($pdf_recipients[strtolower($proposal_email)])) {
        $pdf_recipients[strtolower($proposal_email)] = $proposal_email;
    }
    if (!isset($pdf_recipients[strtolower($to)])) {
        $pdf_recipients[strtolower($to)] = $to;
    }

    $smtp2 = @stream_socket_client("$enc://$host:$port", $errno2, $errstr2, 15);
    if ($smtp2) {
        stream_set_timeout($smtp2, 10);
        smtp_cmd($smtp2, "EHLO " . ($_SERVER['SERVER_NAME'] ?? '127.0.0.1'));
        smtp_cmd($smtp2, "AUTH LOGIN");
        smtp_cmd($smtp2, base64_encode($user));
        smtp_cmd($smtp2, base64_encode($pass));
        foreach ($pdf_recipients as $recipient) {
            smtp_cmd($smtp2, "MAIL FROM:<$from>");
            smtp_cmd($smtp2, "RCPT TO:<$recipient>");
            smtp_cmd($smtp2, "DATA");
            fwrite($smtp2, "Subject: $pdf_subject\r\n");
            fwrite($smtp2, $pdf_headers);
            fwrite($smtp2, "\r\n");
            fwrite($smtp2, $pdf_mail);
            fwrite($smtp2, "\r\n.\r\n");
        }
        smtp_cmd($smtp2, "QUIT");
        fclose($smtp2);
    }
}

ob_end_clean();
echo json_encode(['ok' => true, 'message' => 'Thank you. Your response has been sent and we will be in touch.']);
