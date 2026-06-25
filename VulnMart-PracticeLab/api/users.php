<?php
require_once __DIR__ . '/../includes/session.php';
header('Content-Type: application/json');

// VULNERABLE: Sensitive Data Exposure - no authentication check at all.
// Anyone can hit this endpoint directly and dump every user, including
// password hashes (which are also weak/unsalted MD5 - crackable).
$res = mysqli_query($conn, "SELECT id, username, email, password, role, is_admin FROM users");
$users = [];
while ($row = mysqli_fetch_assoc($res)) $users[] = $row;
echo json_encode($users, JSON_PRETTY_PRINT);
