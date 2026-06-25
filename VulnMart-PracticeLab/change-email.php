<?php
require_once __DIR__ . '/includes/session.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // VULNERABLE: CSRF - no token is generated or checked. Any site can
    // auto-submit a form to this exact URL while the victim is logged in.
    $new_email = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $id = (int)$_SESSION['user']['id'];
    mysqli_query($conn, "UPDATE users SET email = '$new_email' WHERE id = $id");
    $msg = "Email changed to " . htmlspecialchars($new_email);
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Change Email - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Change Email</h2>
<?php if ($msg): ?><p><?= $msg ?></p><?php endif; ?>
<form method="POST">
  New email: <input name="email"><br>
  <button type="submit">Update</button>
</form>
<p class="hint">💡 Open <code>csrf-poc.html</code> in a new tab while logged in here — your email changes without you ever clicking "Update" on this page. Also try the clickjacking PoC.</p>
<a href="index.php">Back</a>
</body></html>
