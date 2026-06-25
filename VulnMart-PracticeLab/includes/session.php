<?php
// VULNERABLE: cookie params missing HttpOnly / Secure / proper SameSite.
// This is what Step 5 in Cybersecurity_Pentest_Guide checks for in F12 > Application > Cookies.
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => false, // should be true
    'secure'   => false, // should be true when served over HTTPS
    'samesite' => 'None' // should be Strict/Lax
]);
session_start();

require_once __DIR__ . '/../config/db.php';

class RememberToken {
    public $id;
    public $username;
    public $is_admin;
}

// VULNERABLE: Insecure Deserialization (PHP Object Injection)
// The "remember_me" cookie is a base64-encoded serialized PHP object.
// unserialize() is called on attacker-controllable input with NO validation.
// Anyone who can craft their own RememberToken object (is_admin = true)
// and base64-encode it can log themselves in as admin without a password.
//
// To forge one yourself (run via `php -r` or a scratch .php file):
//   class RememberToken { public $id=1; public $username='hacker'; public $is_admin=true; }
//   echo base64_encode(serialize(new RememberToken()));
// Then set that string as the `remember_me` cookie value in F12 > Application > Cookies.
if (!isset($_SESSION['user']) && isset($_COOKIE['remember_me'])) {
    $raw = base64_decode($_COOKIE['remember_me']);
    $obj = @unserialize($raw); // never unserialize untrusted input in real apps!
    if ($obj instanceof RememberToken) {
        $_SESSION['user'] = [
            'id'       => $obj->id,
            'username' => $obj->username,
            'is_admin' => $obj->is_admin // fully attacker-controlled if forged
        ];
    }
}
