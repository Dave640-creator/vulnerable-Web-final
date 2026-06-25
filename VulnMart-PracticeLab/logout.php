<?php
require_once __DIR__ . '/includes/session.php';
$_SESSION = [];
session_destroy();
setcookie('remember_me', '', time() - 3600, '/');
header('Location: index.php');
exit;
