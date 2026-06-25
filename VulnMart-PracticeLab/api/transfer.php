<?php
require_once __DIR__ . '/../includes/session.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'not logged in']);
    exit;
}

// VULNERABLE: no CSRF token required for this state-changing action.
// VULNERABLE: HTTP Parameter Pollution - if the request sends the same
// parameter twice (?amount=10&amount=99999), PHP's $_REQUEST silently
// keeps only the LAST value. A validating proxy/WAF that checks the
// FIRST occurrence (common in some stacks) would approve "10" while the
// app actually processes "99999" - the classic HPP bypass pattern.
$amount = $_REQUEST['amount'] ?? 0;
$to = $_REQUEST['to'] ?? 'unknown';

echo json_encode([
    'success' => true,
    'message' => "Transferred ₱$amount to $to",
    'note' => 'No CSRF token was required for this request.'
]);
