<?php
require_once __DIR__ . '/includes/session.php';
$q = $_GET['q'] ?? '';
$results = [];
$sqlError = '';
if ($q !== '') {
    // VULNERABLE: SQL Injection - string concatenation, no prepared statement
    $sql = "SELECT id, name, price, description FROM products WHERE name LIKE '%$q%'";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        $sqlError = mysqli_error($conn);
    } else {
        while ($row = mysqli_fetch_assoc($res)) $results[] = $row;
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Search - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Search Products</h2>
<form method="GET">
  <!-- VULNERABLE: $q is echoed back into the value attribute without escaping -->
  <input type="text" name="q" value="<?= $q ?>">
  <button type="submit">Search</button>
</form>
<p>You searched for: <?= $q ?></p>
<?php if ($sqlError): ?><p class="error">SQL Error: <?= htmlspecialchars($sqlError) ?></p><?php endif; ?>
<ul>
<?php foreach ($results as $r): ?>
  <li><?= $r['name'] ?> - &#8369;<?= $r['price'] ?> &mdash; <?= $r['description'] ?></li>
<?php endforeach; ?>
</ul>
<p class="hint">💡 Reflected XSS: <code>&lt;script&gt;alert(document.cookie)&lt;/script&gt;</code><br>
UNION-based SQLi (find the hidden Christmas item / dump users):<br>
<code>%' UNION SELECT id, username, password, email FROM users-- -</code></p>
<a href="index.php">Back</a>
</body></html>
