<?php
require_once __DIR__ . '/includes/session.php';
$output = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $url = $_POST['url'] ?? '';
    // VULNERABLE: SSRF - the server fetches ANY user-supplied URL with no
    // allowlist and no filtering of internal/private/loopback addresses.
    // An attacker can make the SERVER itself request internal-only
    // endpoints (admin panels, cloud metadata, other internal services)
    // that aren't reachable directly from outside.
    $ctx = stream_context_create(['http' => ['timeout' => 3], 'https' => ['timeout' => 3]]);
    $output = @file_get_contents($url, false, $ctx);
    if ($output === false) $output = '(failed to fetch - check the URL or your php.ini allow_url_fopen setting)';
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Import Avatar From URL - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Import Avatar From URL</h2>
<form method="POST">
  Image URL: <input name="url" size="55" placeholder="http://example.com/avatar.png">
  <button type="submit">Fetch</button>
</form>
<?php if ($output): ?><pre><?= htmlspecialchars(substr($output, 0, 3000)) ?></pre><?php endif; ?>
<p class="hint">💡 Try <code>http://localhost/VulnMart-PracticeLab/api/users.php</code> or <code>http://127.0.0.1/VulnMart-PracticeLab/admin/dashboard.php</code> — the SERVER fetches it for you, bypassing any access restriction that only blocks external visitors.</p>
<a href="index.php">Back</a>
</body></html>
