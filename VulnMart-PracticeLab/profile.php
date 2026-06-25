<?php
require_once __DIR__ . '/includes/session.php';
$id = (int)($_GET['id'] ?? 0);

// VULNERABLE: IDOR - no check that $id belongs to the logged-in user.
// Any logged-in user can view ANY other user's record by changing ?id=
$res = mysqli_query($conn, "SELECT id, username, email, role, bio FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Profile - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>User Profile</h2>
<?php if ($user): ?>
  <p>ID: <?= $user['id'] ?></p>
  <p>Username: <?= $user['username'] ?></p>
  <p>Email: <?= $user['email'] ?></p>
  <p>Role: <?= $user['role'] ?></p>
  <p>Bio: <?= $user['bio'] ?></p>
<?php else: ?>
  <p>User not found.</p>
<?php endif; ?>
<p class="hint">💡 Change <code>?id=</code> in the URL (try 1, 2, 3...) to view other users' data without authorization.</p>
<a href="index.php">Back</a>
</body></html>
