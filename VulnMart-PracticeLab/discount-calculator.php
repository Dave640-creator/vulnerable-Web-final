<?php
require_once __DIR__ . '/includes/session.php';
$result = '';
$ranEval = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $expr = $_POST['expr'] ?? '';
    // VULNERABLE: Server-Side Template Injection -> Remote Code Execution.
    // User input is stripped of {{ }} (mimicking a template engine) and
    // then passed STRAIGHT into eval(). This is intentionally a real,
    // working RCE for practice - see the big warning in README.
    $clean = preg_replace('/\{\{\s*(.*?)\s*\}\}/', '$1', $expr);
    $ranEval = true;
    ob_start();
    $result = @eval("return $clean;");
    $captured = ob_get_clean();
    if ($captured !== '') $result = $captured; // system()/exec() output prints directly
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Discount Calculator - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Discount Calculator</h2>
<p>Enter a template expression, e.g. <code>{{ 10 * 0.9 }}</code></p>
<form method="POST">
  <input name="expr" placeholder="{{ 7*7 }}" size="40">
  <button type="submit">Calculate</button>
</form>
<?php if ($ranEval): ?><p>Result: <code><?= htmlspecialchars((string)$result) ?></code></p><?php endif; ?>
<p class="hint">💡 Detection: <code>{{7*7}}</code> → 49 confirms code execution (classic SSTI test).<br>
Escalation to RCE: <code>{{system('whoami')}}</code> (Linux/macOS) or <code>{{system('whoami')}}</code> works the same on Windows since PHP's system() just runs a shell command either way - try <code>{{system('dir')}}</code> or <code>{{system('ipconfig')}}</code> on Windows.</p>
<a href="index.php">Back</a>
</body></html>
