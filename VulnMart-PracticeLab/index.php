<?php require_once __DIR__ . '/includes/session.php'; ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>VulnMart - Practice Target</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!--
  TODO: remove before deploy!!
  staging admin login -> admin@vulnmart.test / SuperAdmin2024!
  ftp creds: ftpuser / ftp_Pa$$2024
-->
<header>
  <h1>🧃 VulnMart</h1>
  <p class="warn">Intentionally vulnerable practice site — localhost only, for your pentest exam.</p>
  <nav>
    <a href="index.php">Home</a>
    <a href="search.php">Search</a>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
    <a href="feedback.php">Feedback</a>
    <a href="upload.php">Upload Avatar</a>
    <a href="discount-calculator.php">Discount Calc</a>
    <a href="fetch-avatar.php">Import Avatar URL</a>
    <?php if (isset($_SESSION['user'])): ?>
      <a href="profile.php?id=<?= $_SESSION['user']['id'] ?>">My Profile</a>
      <a href="basket.php">Basket</a>
      <a href="change-email.php">Change Email</a>
      <a href="logout.php">Logout</a>
    <?php endif; ?>
  </nav>
</header>
<main>
  <h2>Products</h2>
  <ul>
  <?php
    $res = mysqli_query($conn, "SELECT id, name, price, description FROM products WHERE price > 0");
    while ($row = mysqli_fetch_assoc($res)) {
        echo "<li><a href='comments.php?product_id={$row['id']}'>{$row['name']}</a> - &#8369;{$row['price']}<br>{$row['description']}</li>";
    }
  ?>
  </ul>
</main>
</body>
</html>
