<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';
sendSecurityHeaders();

$isAjax = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')
    || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

$allowedReturns = ['enquiry.php', 'contact-us.php'];
$returnTo = basename((string)($_POST['return_to'] ?? 'enquiry.php'));
if (!in_array($returnTo, $allowedReturns, true)) {
    $returnTo = 'enquiry.php';
}

function respond(bool $success, string $message, bool $isAjax, string $returnTo, array $old = [], ?string $newToken = null): never
{
    if ($isAjax) {
        http_response_code($success ? 200 : 422);
        header('Content-Type: application/json; charset=UTF-8');
        $payload = ['success' => $success, 'message' => $message];
        if ($newToken !== null) {
            $payload['csrf_token'] = $newToken;
        }
        echo json_encode($payload, JSON_THROW_ON_ERROR);
        exit;
    }

    if ($success) {
        $_SESSION['form_success'] = $message;
    } else {
        $_SESSION['form_error'] = $message;
        $_SESSION['form_old']   = $old;
    }
    header('Location: ' . $returnTo, true, 303);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: enquiry.php', true, 302);
    exit;
}

// Honeypot spam trap
if (trim((string)($_POST['website_url'] ?? '')) !== '') {
    respond(true, 'Thank you for your enquiry. Our team will be in touch soon.', $isAjax, $returnTo);
}

// CSRF validation
if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    respond(false, 'Your session expired. Please refresh the page and submit again.', $isAjax, $returnTo);
}

// Simple session rate limit (15 seconds)
$now  = time();
$last = (int)($_SESSION['last_enquiry_ts'] ?? 0);
if ($last > 0 && ($now - $last) < 15) {
    respond(false, 'Please wait a few seconds before submitting another enquiry.', $isAjax, $returnTo);
}

$cleanLine = static function (string $val, int $maxLen): string {
    $val = preg_replace('/[\r\n]+/', ' ', trim($val)) ?? '';
    return mb_substr($val, 0, $maxLen);
};

$firstName   = $cleanLine((string)($_POST['first_name'] ?? ''), 80);
$companyName = $cleanLine((string)($_POST['company_name'] ?? ''), 100);
$companyAdd  = $cleanLine((string)($_POST['company_add'] ?? ''), 180);
$telephone   = $cleanLine((string)($_POST['telephone'] ?? ''), 30);
$emailFrom   = $cleanLine((string)($_POST['email'] ?? ''), 100);
$comments    = mb_substr(trim((string)($_POST['comments'] ?? '')), 0, 4000);

$old = [
    'first_name'   => $firstName,
    'company_name' => $companyName,
    'company_add'  => $companyAdd,
    'telephone'    => $telephone,
    'email'        => $emailFrom,
    'comments'     => $comments,
];

$errors = [];
if ($firstName === '' || mb_strlen($firstName) < 2) {
    $errors[] = 'Please enter your full name.';
}
if ($companyName === '') {
    $errors[] = 'Please enter your company name.';
}
if ($companyAdd === '') {
    $errors[] = 'Please enter your company address.';
}
if ($telephone === '' || !preg_match('/^[0-9+\-\s()]{6,30}$/', $telephone)) {
    $errors[] = 'Please enter a valid phone or WhatsApp number.';
}
if (!filter_var($emailFrom, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (mb_strlen($comments) < 5) {
    $errors[] = 'Please include a brief message or style enquiry.';
}

if (!empty($errors)) {
    respond(false, implode(' ', $errors), $isAjax, $returnTo, $old);
}

$site       = siteConfig();
$emailTo    = $site['contact']['enquiry_recipient'];
$emailCc    = $site['contact']['enquiry_cc'];
$subject    = 'Wholesale Enquiry — ' . $site['brand']['name'] . ' (' . $companyName . ')';

$bodyLines = [
    'New website enquiry received via ' . $site['brand']['domain'],
    str_repeat('-', 52),
    'Full Name:       ' . $firstName,
    'Company Name:    ' . $companyName,
    'Company Address: ' . $companyAdd,
    'Phone/WhatsApp:  ' . $telephone,
    'Email Address:   ' . $emailFrom,
    'Submitted At:    ' . gmdate('Y-m-d H:i:s') . ' UTC',
    str_repeat('-', 52),
    'Enquiry Details:',
    $comments,
];
$body = implode("\r\n", $bodyLines);

// Use domain sender to comply with SPF/DMARC and put visitor in Reply-To
$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'From: ' . $site['brand']['name'] . ' <no-reply@' . $site['brand']['domain'] . '>',
    'Reply-To: ' . $emailFrom,
    'X-Mailer: PHP/' . PHP_VERSION,
];
if ($emailCc !== '') {
    $headers[] = 'Cc: ' . $emailCc;
}

$mailSent = @mail($emailTo, $subject, $body, implode("\r\n", $headers));

// Persist a local backup log in protected storage/ so enquiries are never silently lost
$storageDir = __DIR__ . '/storage';
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0750, true);
}
$logEntry = json_encode([
    'timestamp_utc'   => gmdate('c'),
    'first_name'      => $firstName,
    'company_name'    => $companyName,
    'company_add'     => $companyAdd,
    'telephone'       => $telephone,
    'email'           => $emailFrom,
    'comments'        => $comments,
    'mail_sent'       => $mailSent,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;

$logged = @file_put_contents($storageDir . '/enquiries.log', $logEntry, FILE_APPEND | LOCK_EX) !== false;

if (!$mailSent && !$logged) {
    respond(
        false,
        'We could not deliver your enquiry right now. Please email ' . $site['contact']['emails'][0] . ' directly.',
        $isAjax,
        $returnTo,
        $old
    );
}

$_SESSION['last_enquiry_ts'] = $now;
// Rotate CSRF token on successful submit
$newToken = bin2hex(random_bytes(32));
$_SESSION['csrf_token'] = $newToken;

respond(
    true,
    'Thank you, ' . $firstName . '! Your enquiry has been received. Our export team will respond shortly.',
    $isAjax,
    $returnTo,
    [],
    $newToken
);
