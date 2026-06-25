<?php
require_once __DIR__ . '/includes/session.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // VULNERABLE: Mass Assignment - every POST field is blindly inserted,
    // including 'role' and 'is_admin' which the client should never control.
    // A normal user only sees username/email/password in the form, but
    // an attacker can add extra fields with F12 or curl/Postman.
    $allowedButNotEnforced = ['username', 'email', 'password', 'role', 'is_admin', 'bio'];
    $cols = [];
    $vals = [];
    foreach ($_POST as $key => $val) {
        if ($key === 'password') {
            $cols[] = 'password';
            $vals[] = "MD5('" . mysqli_real_escape_string($conn, $val) . "')";
        } else {
            $cols[] = $key;
            $vals[] = "'" . mysqli_real_escape_string($conn, $val) . "'";
        }
    }
    if (count($cols)) {
        $sql = "INSERT INTO users (" . implode(',', $cols) . ") VALUES (" . implode(',', $vals) . ")";
        if (mysqli_query($conn, $sql)) {
            $msg = "Registered! You can now log in.";
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Register - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Register</h2>
<?php if ($msg): ?><p><?= $msg ?></p><?php endif; ?>
<form method="POST">
  Username: <input name="username"><br>
  Email: <input name="email"><br>
  Password: <input type="password" name="password"><br>
  <button type="submit">Register</button>
</form>
<p class="hint">💡 Intercept this POST (F12 → Network, or Burp/Postman) and add extra fields the form doesn't show, e.g. <code>role=admin</code> and <code>is_admin=1</code>, before it reaches the server.</p>
<a href="index.php">Back</a>
</body></html>
