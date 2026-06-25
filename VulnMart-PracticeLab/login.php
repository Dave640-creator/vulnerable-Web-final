<?php
require_once __DIR__ . '/includes/session.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // VULNERABLE: SQL Injection - raw string concatenation, no prepared statement
    $query = "SELECT * FROM users WHERE email = '$email' AND password = MD5('$password')";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        // VULNERABLE: exposes raw SQL error + query to the attacker
        $error = "SQL Error: " . mysqli_error($conn) . "<br>Query: " . htmlspecialchars($query);
    } elseif (mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user'] = [
            'id' => $user['id'],
            'username' => $user['username'],
            'is_admin' => (bool)$user['is_admin']
        ];

        if (isset($_POST['remember_me'])) {
            // VULNERABLE: PHP Object Injection via serialized cookie (see includes/session.php)
            $token = new RememberToken();
            $token->id = $user['id'];
            $token->username = $user['username'];
            $token->is_admin = (bool)$user['is_admin'];
            setcookie('remember_me', base64_encode(serialize($token)), time() + 86400 * 30, '/');
        }

        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid email or password.";
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Login - VulnMart</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<h2>Login</h2>
<?php if ($error): ?><p class="error"><?= $error ?></p><?php endif; ?>
<form method="POST">
  Email: <input type="text" name="email"><br>
  Password: <input type="password" name="password"><br>
  <label><input type="checkbox" name="remember_me"> Remember me</label><br>
  <button type="submit">Login</button>
</form>
<p class="hint">💡 Try <code>' OR '1'='1' -- </code> as the email, or <code>' AND 1=CONVERT(int,'x')-- </code> to trigger an SQL error.</p>
<a href="index.php">Back</a>
</body></html>
