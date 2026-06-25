<?php
require_once __DIR__ . '/../includes/session.php';
// VULNERABLE: this page is reachable by anyone who guesses /admin/dashboard.php
// (no separate auth wall, no IP restriction). The is_admin check below also
// trusts a session value that can be forged via the remember_me object
// injection bug in includes/session.php - meaning auth can be bypassed
// entirely without ever knowing the admin password.
if (empty($_SESSION['user']['is_admin'])) {
    echo "<p>Access denied. (Note: this page didn't require any login at all to reach it — just guessing the URL got you this far.)</p>";
    exit;
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<h2>🔑 Admin Dashboard</h2>
<p>Welcome, admin! Here's everything:</p>
<ul>
<li><a href="../api/users.php">Dump all users (no auth required)</a></li>
<li><a href="../backup/db_backup.sql">Download leaked DB backup</a></li>
<li><a href="../old/notes.txt">Old internal notes</a></li>
</ul>
</body></html>
